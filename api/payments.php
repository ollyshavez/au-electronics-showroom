<?php
/*
 * AI assistance: AI assisted with troubleshooting the NardoPay integration,
 * including checkout-session creation, server-side verification, payment-status
 * handling, and failed, cancelled or expired transactions in this file.
 */
// NardoPay order checkout and server-to-server payment confirmation.
// The payment webhook is called by NardoPay's server, not by a browser, so it cannot carry
// a CSRF token. It is safe to exempt: it only triggers a server-side lookup with our API key.
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && ($_GET['action'] ?? '') === 'webhook') {
    define('AU_CSRF_EXEMPT', true);
}
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/nardopay.php';

function payment_json($status, $payload) {
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

function result_page($title, $message, $ref = '', $clearCart = false, $payUrl = '') {
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    $safeRef = htmlspecialchars($ref, ENT_QUOTES, 'UTF-8');
    $payLink = preg_match('#^https://#i', $payUrl) ? '<a style="display:inline-block;margin:16px 8px 0 0;padding:12px 18px;background:#F5A623;color:#171717;border-radius:8px;text-decoration:none;font-weight:700" href="' . htmlspecialchars($payUrl, ENT_QUOTES, 'UTF-8') . '">Continue payment</a>' : '';
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>' . $safeTitle . ' · AU Electronics</title><body style="margin:0;background:#f5f6f8;font:16px system-ui;color:#171717"><main style="max-width:520px;margin:12vh auto;padding:32px;background:white;border-radius:16px;box-shadow:0 8px 30px #0001"><h1>' . $safeTitle . '</h1><p>' . $safeMessage . '</p>' . ($safeRef ? '<p><strong>Order reference:</strong> ' . $safeRef . '</p>' : '') . $payLink . '<a style="display:inline-block;margin-top:16px;padding:12px 18px;background:#18181b;color:white;border-radius:8px;text-decoration:none" href="../index.php">Return to AU Electronics</a></main>' . ($clearCart ? '<script>try{localStorage.removeItem("au_cart")}catch(e){}</script>' : '') . '</body></html>';
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$action = (string)($_GET['action'] ?? '');
$apiKey = nardo_api_key();
$publicBase = nardo_public_base();

if ($method === 'GET' && $action === 'config') {
    payment_json(200, ['status' => 'success', 'online_enabled' => (bool)$apiKey && function_exists('curl_init') && $publicBase !== '']);
}

if ($method === 'GET' && $action === 'return') {
    $ref = trim((string)($_GET['order_ref'] ?? ''));
    $order = $ref !== '' ? find_payment_order($ref) : null;
    if (!$order) result_page('Order not found', 'We could not match this payment to an order. Contact AU Electronics for help.', $ref);
    reconcile_nardo_order($ref);
    $order = find_payment_order($ref);
    $paymentStatus = (string)($order['payment_status'] ?? '');
    if ($paymentStatus === 'Paid') {
        result_page('Payment confirmed', 'Your payment has been verified and your order is being processed.', $ref, true);
    }
    if ($paymentStatus === 'Cancelled') {
        result_page('Payment not completed', 'The payment was not completed. The order is cancelled and reserved stock has been released.', $ref);
    }
    if (isset($_GET['cancelled'])) {
        $session = !empty($order['nardo_session_id']) ? session_payload(nardo_session((string)$order['nardo_session_id'])) : null;
        result_page('Payment not completed', 'You left before paying, so this order is still unpaid. You can continue the payment, or contact AU Electronics for help.', $ref, false, nardo_checkout_url($session));
    }
    result_page('Payment is being confirmed', 'We have not yet received confirmation from NardoPay. Your order remains unpaid until their server verifies it. Refresh this page in a minute, or contact AU Electronics if this message remains.', $ref);
}

// Webhook data is treated only as a lookup hint. Payment is confirmed by fetching the session with the server API key.
if ($method === 'POST' && $action === 'webhook') {
    $event = json_decode(file_get_contents('php://input'), true) ?: [];
    $payload = is_array($event['data'] ?? null) ? $event['data'] : $event;
    $ref = trim((string)($payload['client_reference_id'] ?? $payload['metadata']['order_ref'] ?? ''));
    $sessionId = trim((string)($payload['checkout_session_id'] ?? $payload['session_id'] ?? ''));
    if ($ref !== '' && $sessionId !== '') confirm_nardo_payment($ref, $sessionId);
    payment_json(200, ['status' => 'received']);
}

if ($method !== 'POST' || $action !== 'initialize') payment_json(404, ['status' => 'error', 'message' => 'Payment endpoint not found.']);
if (!$apiKey || !function_exists('curl_init') || $publicBase === '') payment_json(503, ['status' => 'error', 'message' => 'Online payment is not configured yet. Cash on delivery remains available.']);
$input = json_decode(file_get_contents('php://input'), true) ?: [];
$ref = trim((string)($input['order_ref'] ?? ''));
$order = $ref !== '' ? find_payment_order($ref) : null;
if (!$order || ($order['payment_method'] ?? '') !== 'NardoPay (Mobile Money / Card)') payment_json(404, ['status' => 'error', 'message' => 'Unable to find an NardoPay order.']);
if (($order['payment_status'] ?? '') === 'Paid') payment_json(409, ['status' => 'error', 'message' => 'This order is already paid.']);
if (($order['payment_status'] ?? '') !== 'Awaiting Payment') payment_json(409, ['status' => 'error', 'order_state' => 'cancelled', 'message' => 'This order was cancelled. Please place a new order.']);
if (empty($order['customer_email']) || !filter_var($order['customer_email'], FILTER_VALIDATE_EMAIL)) payment_json(400, ['status' => 'error', 'message' => 'A valid email address is required for online payment.']);
$returnUrl = $publicBase . '/api/payments.php?action=return&order_ref=' . rawurlencode($ref);
// NardoPay only accepts HTTPS webhooks. Without HTTPS, payments are confirmed on return and by reconciliation.
$webhookUrl = stripos($publicBase, 'https://') === 0 ? $publicBase . '/api/payments.php?action=webhook' : '';
$linkCode = (string)($order['nardo_link_code'] ?? '');
if ($linkCode === '') {
    $linkRequest = [
        'link_type' => 'payment',
        'product_name' => 'AU Electronics order ' . $ref,
        'amount' => (int)$order['total_amount'],
        'amount_mode' => 'fixed',
        'currency' => 'RWF',
        'description' => 'Online order ' . $ref,
        'metadata' => ['order_ref' => $ref],
        'redirect_url' => $returnUrl
    ];
    if ($webhookUrl !== '') $linkRequest['webhook_url'] = $webhookUrl;
    $linkResponse = nardo_request('POST', '/create-payment-link-api', $linkRequest);
    $linkData = $linkResponse['data']['data'] ?? ($linkResponse['data'] ?? []);
    $linkCode = (string)($linkData['link_code'] ?? '');
    if (($linkResponse['http_status'] ?? 0) !== 200 || $linkCode === '') {
        $uncertain = !empty($linkResponse['transport_error']) || (int)($linkResponse['http_status'] ?? 0) === 200;
        payment_json(502, ['status' => 'error', 'message' => $uncertain
            ? 'NardoPay is slow to respond. You have not been charged. Please try again.'
            : 'NardoPay could not create the payment link. Your order remains unpaid; please try again or contact AU Electronics.']);
    }
    // NardoPay charges in the merchant account currency and ignores the requested one.
    $linkCurrency = strtoupper((string)($linkData['currency'] ?? ''));
    if ($linkCurrency !== 'RWF') {
        error_log('AU Electronics: NardoPay link currency is "' . $linkCurrency . '", expected RWF. Checkout blocked.');
        payment_json(502, ['status' => 'error', 'message' => 'Online payment is unavailable right now. You have not been charged.']);
    }
    if (!save_nardo_session($ref, $linkCode, '')) payment_json(500, ['status' => 'error', 'message' => 'We could not prepare the payment. You have not been charged. Please try again.']);
}

$sessionId = (string)($order['nardo_session_id'] ?? '');
$checkoutUrl = '';
if ($sessionId !== '') {
    $existing = session_payload(nardo_session($sessionId));
    $checkoutUrl = nardo_checkout_url($existing);
    if ($checkoutUrl === '') {
        // The session is no longer open: settle the order, then say what happened.
        reconcile_nardo_order($ref);
        $state = (string)(find_payment_order($ref)['payment_status'] ?? '');
        if ($state === 'Paid') payment_json(409, ['status' => 'error', 'order_state' => 'paid', 'message' => 'This order is already paid.']);
        if ($state !== 'Awaiting Payment') payment_json(409, ['status' => 'error', 'order_state' => 'cancelled', 'message' => 'The payment time ran out, so this order was cancelled. Please place it again.']);
        payment_json(502, ['status' => 'error', 'message' => 'NardoPay is still checking this payment. If you already paid, do not pay again. Otherwise try again in a minute.']);
    }
} else {
    $rawPhone = trim((string)($order['payment_phone'] ?? '')) ?: trim((string)($order['customer_phone'] ?? ''));
    $phone = preg_replace('/\D+/', '', $rawPhone);
    if (strpos($phone, '250') === 0) $phone = '+' . $phone;
    elseif (strpos($phone, '0') === 0) $phone = '+250' . substr($phone, 1);
    $customer = ['email' => $order['customer_email'], 'name' => $order['customer_name']];
    if (preg_match('/^\+\d{10,15}$/', $phone)) $customer['phone'] = $phone;
    $sessionResponse = nardo_request('POST', '/create-checkout-session', [
        'link_code' => $linkCode,
        'customer' => $customer,
        'client_reference_id' => $ref,
        'metadata' => ['order_ref' => $ref],
        'success_url' => $returnUrl,
        'cancel_url' => $returnUrl . '&cancelled=1',
        'expires_in_minutes' => 120
    ]);
    $sessionData = $sessionResponse['data']['data'] ?? ($sessionResponse['data'] ?? []);
    $sessionId = (string)($sessionData['id'] ?? '');
    $checkoutUrl = (string)($sessionData['url'] ?? '');
    if (($sessionResponse['http_status'] ?? 0) !== 201 || $sessionId === '' || !filter_var($checkoutUrl, FILTER_VALIDATE_URL)) {
        $uncertain = !empty($sessionResponse['transport_error']) || $sessionId !== '';
        payment_json(502, ['status' => 'error', 'message' => $uncertain
            ? 'NardoPay is slow to respond. You have not been charged. Please try again.'
            : 'NardoPay could not start checkout. Your order remains unpaid; please try again or contact AU Electronics.']);
    }
    if (!save_nardo_session($ref, $linkCode, $sessionId)) payment_json(500, ['status' => 'error', 'message' => 'We could not prepare the payment. You have not been charged. Please try again.']);
}
payment_json(200, ['status' => 'success', 'checkout_url' => $checkoutUrl]);
