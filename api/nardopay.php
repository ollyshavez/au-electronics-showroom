<?php
/*
 * AI assistance: AI assisted with NardoPay payment verification and reconciliation,
 * order-status transitions, failed/cancelled/expired payment handling, and
 * restoring reserved stock in this file.
 */
// NardoPay client and order settlement, shared by payments.php and orders.php.
// The API key stays on the server: environment variable or config.local.php.

const NARDO_API_ROOT = 'https://mczqwqsvumfsneoknlep.supabase.co/functions/v1';

function nardo_api_key() {
    global $au_config;
    return trim((string)(getenv('NARDOPAY_API_KEY') ?: ($au_config['nardopay_api_key'] ?? '')));
}

function nardo_request($method, $path, $body = null) {
    $key = nardo_api_key();
    if (!$key || !function_exists('curl_init')) return null;
    $curl = curl_init(NARDO_API_ROOT . $path);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $key, 'Content-Type: application/json', 'Accept: application/json'],
        CURLOPT_TIMEOUT => 25,
        CURLOPT_CONNECTTIMEOUT => 10
    ]);
    if ($body !== null) curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($body));
    $raw = curl_exec($curl);
    $status = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $transportError = curl_errno($curl) !== 0;
    curl_close($curl);
    return ['http_status' => $status, 'transport_error' => $transportError, 'data' => is_string($raw) ? json_decode($raw, true) : null];
}

function nardo_public_base() {
    global $au_config;
    $base = rtrim(trim((string)(getenv('NARDOPAY_PUBLIC_URL') ?: ($au_config['public_url'] ?? ''))), '/');
    if (!$base || !filter_var($base, FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($base, PHP_URL_SCHEME)), ['http', 'https'], true)) return '';
    return $base;
}

function find_payment_order($ref) {
    global $conn, $use_mysql;
    if ($use_mysql && $conn) {
        $stmt = $conn->prepare('SELECT * FROM au_orders WHERE order_ref = ? LIMIT 1');
        if (!$stmt) return null;
        $stmt->bind_param('s', $ref);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }
    $store = get_json_store();
    foreach (($store['orders'] ?? []) as $order) if (hash_equals((string)($order['order_ref'] ?? ''), $ref)) return $order;
    return null;
}

function save_nardo_session($ref, $linkCode, $sessionId) {
    global $conn, $use_mysql;
    $dbSaved = false;
    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("UPDATE au_orders SET nardo_link_code = ?, nardo_session_id = ? WHERE order_ref = ? AND payment_status = 'Awaiting Payment'");
        if (!$stmt) return false;
        $stmt->bind_param('sss', $linkCode, $sessionId, $ref);
        if (!$stmt->execute()) return false;
        $dbSaved = $stmt->affected_rows === 1;
    }
    $store = get_json_store();
    $changed = false;
    foreach (($store['orders'] ?? []) as &$order) {
        if (hash_equals((string)($order['order_ref'] ?? ''), $ref)) {
            $order['nardo_link_code'] = $linkCode;
            $order['nardo_session_id'] = $sessionId;
            $changed = true;
            break;
        }
    }
    unset($order);
    if ($changed) save_json_store($store);
    return ($use_mysql && $conn) ? $dbSaved : $changed;
}

function set_paid_if_pending($ref) {
    global $conn, $use_mysql;
    $dbPaid = false;
    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("UPDATE au_orders SET payment_status = 'Paid', order_status = 'Processing' WHERE order_ref = ? AND payment_status = 'Awaiting Payment'");
        if (!$stmt) return false;
        $stmt->bind_param('s', $ref);
        if (!$stmt->execute()) return false;
        if ($stmt->affected_rows === 1) {
            $dbPaid = true;
        } else {
            $check = $conn->prepare('SELECT payment_status FROM au_orders WHERE order_ref = ? LIMIT 1');
            if (!$check) return false;
            $check->bind_param('s', $ref);
            $check->execute();
            $row = $check->get_result()->fetch_assoc();
            $dbPaid = ($row['payment_status'] ?? '') === 'Paid';
        }
    }
    $store = get_json_store();
    $changed = false;
    foreach (($store['orders'] ?? []) as &$order) {
        if (hash_equals((string)($order['order_ref'] ?? ''), $ref) && ($order['payment_status'] ?? '') === 'Awaiting Payment') {
            $order['payment_status'] = 'Paid';
            $order['order_status'] = 'Processing';
            $changed = true;
            break;
        }
    }
    unset($order);
    if ($changed) save_json_store($store);
    return ($use_mysql && $conn) ? $dbPaid : $changed;
}

function cancel_unpaid_order($ref) {
    global $conn, $use_mysql;
    if ($use_mysql && $conn) {
        $conn->begin_transaction();
        $find = $conn->prepare("SELECT id FROM au_orders WHERE order_ref = ? AND payment_status = 'Awaiting Payment' FOR UPDATE");
        if (!$find) { $conn->rollback(); return false; }
        $find->bind_param('s', $ref);
        $find->execute();
        $row = $find->get_result()->fetch_assoc();
        if (!$row) { $conn->rollback(); return true; }
        $id = (int)$row['id'];
        $items = $conn->prepare('SELECT product_id, quantity FROM au_order_items WHERE order_id = ?');
        $items->bind_param('i', $id);
        $items->execute();
        $result = $items->get_result();
        $restore = $conn->prepare('UPDATE au_products SET stock = stock + ? WHERE id = ?');
        while ($item = $result->fetch_assoc()) {
            $qty = (int)$item['quantity'];
            $productId = (string)$item['product_id'];
            $restore->bind_param('is', $qty, $productId);
            if (!$restore->execute()) { $conn->rollback(); return false; }
        }
        $update = $conn->prepare("UPDATE au_orders SET payment_status = 'Cancelled', order_status = 'Cancelled' WHERE id = ? AND payment_status = 'Awaiting Payment'");
        $update->bind_param('i', $id);
        if (!$update->execute() || $update->affected_rows !== 1 || !$conn->commit()) { $conn->rollback(); return false; }
    }
    $store = get_json_store();
    foreach (($store['orders'] ?? []) as &$order) {
        if (hash_equals((string)($order['order_ref'] ?? ''), $ref) && ($order['payment_status'] ?? '') === 'Awaiting Payment') {
            $order['payment_status'] = 'Cancelled';
            $order['order_status'] = 'Cancelled';
            foreach (($order['items'] ?? []) as $item) {
                foreach ($store['products'] as &$product) {
                    if ((string)$product['id'] === (string)$item['product_id']) {
                        $product['stock'] = (int)$product['stock'] + (int)$item['quantity'];
                        break;
                    }
                }
                unset($product);
            }
            save_json_store($store);
            break;
        }
    }
    unset($order);
    return true;
}

function nardo_session($sessionId) {
    return nardo_request('GET', '/create-checkout-session?id=' . rawurlencode($sessionId));
}

function session_payload($response) {
    if (!$response || ($response['http_status'] ?? 0) !== 200 || !is_array($response['data'] ?? null)) return null;
    $data = $response['data'];
    return is_array($data['data'] ?? null) ? $data['data'] : $data;
}

// Reading a session returns no checkout URL, so rebuild it while the session is open.
function nardo_checkout_url($session) {
    if (!empty($session['url'])) return (string)$session['url'];
    if (strtolower((string)($session['status'] ?? '')) !== 'open' || empty($session['link_code']) || empty($session['id'])) return '';
    return 'https://nardopay.com/p/' . rawurlencode($session['link_code']) . '?pay=1&cs=' . rawurlencode($session['id']);
}

function confirm_nardo_session($order, $session) {
    $ref = (string)$order['order_ref'];
    if (!hash_equals($ref, (string)($session['client_reference_id'] ?? '')) || empty($session['transaction_id'])) return false;
    if (isset($session['currency']) && strtoupper((string)$session['currency']) !== 'RWF') return false;
    if (isset($session['amount']) && (int)round((float)$session['amount']) !== (int)$order['total_amount']) return false;
    $status = strtolower((string)($session['status'] ?? ''));
    if ($status !== '' && empty($session['completed_at']) && !in_array($status, ['paid', 'complete', 'completed', 'succeeded', 'success'], true)) return false;
    return set_paid_if_pending($ref);
}

function confirm_nardo_payment($ref, $sessionId) {
    $order = find_payment_order($ref);
    if (!$order || empty($order['nardo_session_id']) || !hash_equals((string)$order['nardo_session_id'], $sessionId)) return false;
    $session = session_payload(nardo_session($sessionId));
    return $session ? confirm_nardo_session($order, $session) : false;
}

// Settle one unpaid online order against NardoPay. Covers customers who pay and
// never return to the store, and servers without HTTPS, where no webhook arrives.
// Returns false only when NardoPay could not be reached.
function reconcile_nardo_order($ref) {
    if (nardo_api_key() === '') return true;
    $order = find_payment_order($ref);
    if (!$order || ($order['payment_status'] ?? '') !== 'Awaiting Payment' || empty($order['nardo_session_id'])) return true;
    $ref = (string)$order['order_ref'];
    $response = nardo_session((string)$order['nardo_session_id']);
    if (!$response || $response['transport_error']) return false;
    $session = session_payload($response);
    if (!$session) return true;
    if (confirm_nardo_session($order, $session)) return true;
    if (empty($session['transaction_id']) && in_array(strtolower((string)($session['status'] ?? '')), ['cancelled', 'canceled', 'failed', 'expired'], true)) {
        cancel_unpaid_order($ref);
    }
    return true;
}

function reconcile_open_nardo_orders($limit = 5) {
    global $conn, $use_mysql;
    if (!$use_mysql || !$conn || nardo_api_key() === '') return;
    $result = $conn->query("SELECT order_ref FROM au_orders WHERE payment_status = 'Awaiting Payment' AND nardo_session_id <> '' ORDER BY created_at DESC LIMIT " . (int)$limit);
    while ($result && ($row = $result->fetch_assoc())) {
        if (!reconcile_nardo_order($row['order_ref'])) return;
    }
}
