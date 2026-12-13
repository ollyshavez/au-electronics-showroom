<?php
/*
 * AI assistance: AI assisted with database transaction logic, product stock
 * validation, concurrent order handling, and order/payment-status updates
 * implemented in this file.
 */
// AU Electronics - Orders & Checkout API Endpoint
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/nardopay.php';

$method = $_SERVER['REQUEST_METHOD'];

// GET: Retrieve orders (Admin or Customer Tracking)
if ($method === 'GET') {
    $ref = isset($_GET['ref']) ? trim($_GET['ref']) : '';
    $phone = isset($_GET['phone']) ? trim($_GET['phone']) : '';

    if (!empty($ref)) {
        if ($phone === '') {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Enter the phone number used when placing this order.']);
            exit;
        }
        // Customer Order Tracking
        reconcile_nardo_order($ref);
        $order = null;

        if ($use_mysql && $conn) {
            $stmt = $conn->prepare("SELECT * FROM `au_orders` WHERE UPPER(`order_ref`) = UPPER(?)");
            $stmt->bind_param("s", $ref);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($row = $res->fetch_assoc()) {
                $order_id = $row['id'];
                $item_stmt = $conn->prepare("SELECT * FROM `au_order_items` WHERE `order_id` = ?");
                $item_stmt->bind_param("i", $order_id);
                $item_stmt->execute();
                $item_res = $item_stmt->get_result();
                $items = [];
                while ($i = $item_res->fetch_assoc()) {
                    $items[] = $i;
                }
                $row['items'] = $items;
                $order = $row;
            }
        } else {
            $store = get_json_store();
            foreach ($store['orders'] as $o) {
                if (strcasecmp($o['order_ref'], $ref) === 0) {
                    $order = $o;
                    break;
                }
            }
        }

        if ($order) {
            $clean_input_phone = preg_replace('/\D+/', '', $phone);
            $clean_order_phone = preg_replace('/\D+/', '', $order['customer_phone']);
            $normalize_rw_phone = static function ($value) {
                if (strpos($value, '250') === 0 && strlen($value) === 12) return substr($value, 3);
                if (strpos($value, '0') === 0 && strlen($value) === 10) return substr($value, 1);
                return $value;
            };
            if (strlen($clean_input_phone) < 9 || $normalize_rw_phone($clean_input_phone) !== $normalize_rw_phone($clean_order_phone)) {
                http_response_code(403);
                echo json_encode(['status' => 'error', 'message' => 'The order reference and phone number do not match.']);
                exit;
            }
            $safe_items = array_map(static function ($item) {
                return [
                    'product_name' => $item['product_name'] ?? '',
                    'quantity' => (int)($item['quantity'] ?? 0),
                    'price' => (int)($item['price'] ?? 0),
                    'subtotal' => (int)($item['subtotal'] ?? ((int)($item['price'] ?? 0) * (int)($item['quantity'] ?? 0)))
                ];
            }, $order['items'] ?? []);
            echo json_encode(['status' => 'success', 'order' => [
                'order_ref' => $order['order_ref'],
                'order_status' => $order['order_status'],
                'delivery_district' => $order['delivery_district'],
                'delivery_method' => $order['delivery_method'],
                'payment_method' => $order['payment_method'],
                'payment_status' => $order['payment_status'],
                'total_amount' => (int)$order['total_amount'],
                'items' => $safe_items
            ]]);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => "Order reference '$ref' was not found in our system."]);
        }
        exit;
    }

    // Admin: List all orders
    if (!is_admin_authenticated()) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Admin access required to list all orders.']);
        exit;
    }
    reconcile_open_nardo_orders();
    $orders = [];
    if ($use_mysql && $conn) {
        $res = $conn->query("SELECT * FROM `au_orders` ORDER BY `created_at` DESC");
        while ($row = $res->fetch_assoc()) {
            $order_id = $row['id'];
            $item_stmt = $conn->prepare("SELECT * FROM `au_order_items` WHERE `order_id` = ?");
            $item_stmt->bind_param("i", $order_id);
            $item_stmt->execute();
            $item_res = $item_stmt->get_result();
            $items = [];
            while ($i = $item_res->fetch_assoc()) {
                $items[] = $i;
            }
            $row['items'] = $items;
            $orders[] = $row;
        }
    } else {
        $store = get_json_store();
        $orders = isset($store['orders']) ? $store['orders'] : [];
    }

    echo json_encode([
        'status' => 'success',
        'count' => count($orders),
        'orders' => $orders
    ]);
    exit;
}

// POST: Place New Order
if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input) || empty($input['items'])) {
        json_fail(400, 'Please provide customer name, phone number, and at least one item.');
    }

    // Clean every text field (control characters removed, whitespace collapsed) and validate it.
    $customer_name = clean_text($input['customer_name'] ?? '');
    $customer_phone = normalize_rw_phone($input['customer_phone'] ?? '');
    $customer_email = strtolower(clean_text($input['customer_email'] ?? ''));
    $delivery_district = clean_text($input['delivery_district'] ?? '') ?: 'Gasabo';
    $delivery_address = clean_multiline($input['delivery_address'] ?? '');
    $notes = clean_multiline($input['notes'] ?? '');

    if (!is_valid_person_name($customer_name)) json_fail(400, 'Please enter your full name (2-100 letters).');
    if ($customer_phone === '') json_fail(400, 'Please enter a valid MTN or Airtel phone number, for example 078 123 4567.');
    if ($customer_email !== '' && !is_valid_email($customer_email)) json_fail(400, 'Please enter a valid email address.');
    if ($delivery_district !== 'Showroom Pickup' && !in_array($delivery_district, allowed_districts(), true)) {
        json_fail(400, 'Please choose a delivery district from the list.');
    }
    if ($delivery_district === 'Showroom Pickup') {
        $delivery_address = 'KN 48 Street Showroom, Kigali';
    } elseif (au_strlen($delivery_address) < 3) {
        json_fail(400, 'Please enter your delivery address or a nearby landmark.');
    }
    if (au_strlen($delivery_address) > 500) json_fail(400, 'The delivery address must be 500 characters or fewer.');
    if (au_strlen($notes) > 1000) json_fail(400, 'Order notes must be 1,000 characters or fewer.');

    // The fee and delivery method are worked out here, never trusted from the browser.
    if ($delivery_district === 'Showroom Pickup') {
        $delivery_fee = 0;
        $delivery_method = 'Showroom Pickup (KN 48 St)';
    } elseif (in_array($delivery_district, ['Gasabo', 'Kicukiro', 'Nyarugenge'], true)) {
        $delivery_fee = 2000;
        $delivery_method = 'Standard Kigali Courier';
    } else {
        $delivery_fee = 5000;
        $delivery_method = 'Rwanda Inter-District Express';
    }

    $payment_method = clean_text($input['payment_method'] ?? '') ?: 'Cash on Delivery';
    if (!in_array($payment_method, ['NardoPay (Mobile Money / Card)', 'Cash on Delivery'], true)) {
        json_fail(400, 'Please select a valid payment method.');
    }
    $payment_phone = normalize_rw_phone($input['payment_phone'] ?? '') ?: $customer_phone;
    $payment_status = ($payment_method === 'Cash on Delivery') ? 'Pending (Pay on Delivery)' : 'Awaiting Payment';
    $discount = 0;

    $items = $input['items'];
    if (!is_array($items) || count($items) > 50) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Your bag contains an invalid number of items.']);
        exit;
    }
    $storeLock = (!$use_mysql || !$conn) ? lock_json_store() : null;
    $store = get_json_store((bool)$storeLock);
    $catalog = [];
    $reject_order = static function ($status, $message) use ($conn, $use_mysql) {
        if ($use_mysql && $conn) $conn->rollback();
        http_response_code($status);
        echo json_encode(['status' => 'error', 'message' => $message]);
        exit;
    };
    if ($use_mysql && $conn) {
        $conn->begin_transaction();
        $lookup = $conn->prepare("SELECT `id`, `name`, `price`, `stock`, `variants_json` FROM `au_products` WHERE `id` = ? FOR UPDATE");
        if (!$lookup) $reject_order(500, 'Unable to check current inventory. Please try again.');
        $requested = [];
        foreach ($items as $item) {
            $productId = (string)($item['product_id'] ?? '');
            $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
            if ($productId === '' || !$quantity || $quantity < 1 || $quantity > 99) $reject_order(400, 'One of the items or quantities in your bag is invalid.');
            $requested[$productId] = ($requested[$productId] ?? 0) + $quantity;
        }
        foreach ($requested as $productId => $quantity) {
            $lookup->bind_param('s', $productId);
            if (!$lookup->execute()) $reject_order(500, 'Unable to check current inventory. Please try again.');
            $product = $lookup->get_result()->fetch_assoc();
            if (!$product) $reject_order(400, 'One of the products in your bag is no longer available.');
            if ((int)$product['stock'] < $quantity) $reject_order(409, $product['name'] . ' does not have enough stock for that quantity.');
            $product['variants'] = !empty($product['variants_json']) ? (json_decode($product['variants_json'], true) ?: []) : [];
            $catalog[$productId] = $product;
        }
    } else {
        foreach (($store['products'] ?? []) as $product) $catalog[(string)$product['id']] = $product;
    }
    $requested = [];
    foreach ($items as &$item) {
        $productId = (string)($item['product_id'] ?? '');
        $quantity = filter_var($item['quantity'] ?? null, FILTER_VALIDATE_INT);
        if (!isset($catalog[$productId]) || !$quantity || $quantity < 1 || $quantity > 99) {
            $reject_order(400, 'One of the items or quantities in your bag is invalid.');
        }
        $requested[$productId] = ($requested[$productId] ?? 0) + $quantity;
        $product = $catalog[$productId];
        $variantId = (string)($item['variant_id'] ?? '');
        if (!empty($product['variants'])) {
            $variantIndex = null;
            foreach ($product['variants'] as $index => $candidate) {
                if ((string)($candidate['id'] ?? '') === $variantId) { $variantIndex = $index; break; }
            }
            if ($variantIndex === null) $reject_order(400, 'Please select a valid color and storage option for ' . $product['name'] . '.');
            $variant = $product['variants'][$variantIndex];
            if ((int)$product['stock'] < $requested[$productId]) {
                $reject_order(409, $product['name'] . ' does not have enough stock for that quantity.');
            }
            $item['variant_id'] = $variantId;
            $item['price'] = (int)($variant['price'] ?? $product['price']);
            $item['product_name'] = $product['name'] . ' · ' . ($variant['color'] ?? '') . ' · ' . ($variant['storage'] ?? '');
        } else {
            if ($variantId !== '') $reject_order(400, 'The selected product option is no longer valid.');
            if ((int)$product['stock'] < $requested[$productId]) {
                $reject_order(409, $product['name'] . ' does not have enough stock for that quantity.');
            }
            $item['price'] = (int)$product['price'];
            $item['product_name'] = $product['name'];
        }
    }
    unset($item);
    $subtotal = 0;
    foreach ($items as $item) {
        $subtotal += ((int)$item['price'] * (int)$item['quantity']);
    }
    $coupon_code = !empty($input['coupon_code']) ? strtoupper(trim($input['coupon_code'])) : '';
    if ($coupon_code !== '') {
        $coupon = find_active_coupon($coupon_code);
        if (!$coupon) $reject_order(400, 'This coupon code is no longer valid. Remove it from your bag and try again.');
        // A coupon tied to one product only discounts that product.
        $coupon_product = (string)($coupon['product_id'] ?? '');
        $eligible = 0;
        foreach ($items as $item) {
            if ($coupon_product === '' || (string)$item['product_id'] === $coupon_product) {
                $eligible += (int)$item['price'] * (int)$item['quantity'];
            }
        }
        $value = max(0, (int)($coupon['value'] ?? 0));
        $discount = ($coupon['type'] ?? '') === 'percent'
            ? (int)round($eligible * min(100, $value) / 100)
            : min($eligible, $value);
        // A free-delivery coupon also removes the delivery fee when its product is in the order.
        if (!empty($coupon['free_delivery']) && $eligible > 0) $delivery_fee = 0;
    }

    $total_amount = max(0, $subtotal - $discount + $delivery_fee);
    $order_ref = 'AU-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
    $order_status = ($payment_method === 'NardoPay (Mobile Money / Card)') ? 'Awaiting Payment' : 'Processing';
    $created_at = date('Y-m-d H:i:s');
    $user_id = !empty($_SESSION['au_user']['id']) ? (int)$_SESSION['au_user']['id'] : null;

    $new_order = [
        'user_id' => $user_id,
        'order_ref' => $order_ref,
        'customer_name' => $customer_name,
        'customer_phone' => $customer_phone,
        'customer_email' => $customer_email,
        'delivery_district' => $delivery_district,
        'delivery_address' => $delivery_address,
        'delivery_method' => $delivery_method,
        'delivery_fee' => $delivery_fee,
        'payment_method' => $payment_method,
        'payment_status' => $payment_status,
        'payment_phone' => $payment_phone,
        'subtotal' => $subtotal,
        'discount' => $discount,
        'total_amount' => $total_amount,
        'order_status' => $order_status,
        'notes' => $notes,
        'items' => $items,
        'created_at' => $created_at
    ];

    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("INSERT INTO `au_orders` (`user_id`, `order_ref`, `customer_name`, `customer_phone`, `customer_email`, `delivery_district`, `delivery_address`, `delivery_method`, `delivery_fee`, `payment_method`, `payment_status`, `payment_phone`, `subtotal`, `discount`, `total_amount`, `order_status`, `notes`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssssisssiiiss",
            $user_id, $order_ref, $customer_name, $customer_phone, $customer_email, $delivery_district, $delivery_address, $delivery_method, $delivery_fee, $payment_method, $payment_status, $payment_phone, $subtotal, $discount, $total_amount, $order_status, $notes
        );
        if (!$stmt->execute()) $reject_order(500, 'We could not save your order. Please try again.');
        $new_order_id = $conn->insert_id;
        $new_order['id'] = $new_order_id;

        // Insert items & decrease stock
        $item_stmt = $conn->prepare("INSERT INTO `au_order_items` (`order_id`, `product_id`, `variant_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stock_stmt = $conn->prepare("UPDATE `au_products` SET `stock` = `stock` - ? WHERE `id` = ? AND `stock` >= ?");

        foreach ($items as $it) {
            $p_sub = (int)$it['price'] * (int)$it['quantity'];
            $p_qty = (int)$it['quantity'];
            $p_price = (int)$it['price'];
            $p_id = $it['product_id'];
            $p_variant_id = (string)($it['variant_id'] ?? '');
            $p_name = $it['product_name'];

            $item_stmt->bind_param("isssiii", $new_order_id, $p_id, $p_variant_id, $p_name, $p_price, $p_qty, $p_sub);
            if (!$item_stmt->execute()) $reject_order(500, 'We could not save your order. Please try again.');

            $stock_stmt->bind_param("isi", $p_qty, $p_id, $p_qty);
            if (!$stock_stmt->execute() || $stock_stmt->affected_rows !== 1) $reject_order(409, $p_name . ' is no longer available in that quantity.');
        }
        if (!$conn->commit()) $reject_order(500, 'Unable to complete your order. Please try again.');
    }

    // Mirror successful orders to JSON for local fallback and recovery.
    if ($use_mysql && $conn) {
        $storeLock = lock_json_store();
        $store = get_json_store((bool)$storeLock);
    }
    if (!$use_mysql) $new_order['id'] = count($store['orders']) + 1;
    $store['orders'][] = $new_order;

    // Deduct stock in JSON store
    foreach ($items as $it) {
        foreach ($store['products'] as &$sp) {
            if ($sp['id'] === $it['product_id']) {
                $sp['stock'] = max(0, $sp['stock'] - (int)$it['quantity']);
                break;
            }
        }
    }
    $saved = save_json_store($store, (bool)$storeLock);
    unlock_json_store($storeLock);
    if (!$saved && !$use_mysql) $reject_order(500, 'We could not save your order. Please try again or contact AU Electronics.');

    echo json_encode([
        'status' => 'success',
        'message' => 'Order placed successfully!',
        'order' => $new_order
    ]);
    exit;
}

// PATCH: Update Order Status or Payment Status
if ($method === 'PATCH' || $method === 'PUT') {
    if (!is_admin_authenticated()) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Admin authorization required.']);
        exit;
    }
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || empty($input['order_ref']) || (empty($input['order_status']) && empty($input['payment_status']))) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Order reference and status update are required.']);
        exit;
    }

    $ref = clean_text($input['order_ref']);
    $new_status = isset($input['order_status']) ? clean_text($input['order_status']) : null;
    $new_payment = isset($input['payment_status']) ? clean_text($input['payment_status']) : null;
    // Only the statuses the back office offers (and the payment system sets) are accepted.
    $order_statuses = ['Awaiting Payment', 'Processing', 'Out for Delivery', 'Delivered', 'Cancelled'];
    $payment_statuses = ['Awaiting Payment', 'Pending', 'Pending (Pay on Delivery)', 'Paid', 'Paid (MoMo Verified)', 'Paid (Cash)', 'Cancelled'];
    if ($new_status !== null && !in_array($new_status, $order_statuses, true)) json_fail(400, 'That order status is not allowed.');
    if ($new_payment !== null && !in_array($new_payment, $payment_statuses, true)) json_fail(400, 'That payment status is not allowed.');

    if ($use_mysql && $conn) {
        if ($new_status !== null) {
            $stmt = $conn->prepare("UPDATE `au_orders` SET `order_status` = ? WHERE `order_ref` = ?");
            $stmt->bind_param("ss", $new_status, $ref);
            $stmt->execute();
        }
        if ($new_payment !== null) {
            $stmt = $conn->prepare("UPDATE `au_orders` SET `payment_status` = ? WHERE `order_ref` = ?");
            $stmt->bind_param("ss", $new_payment, $ref);
            $stmt->execute();
        }
    }

    $store = get_json_store();
    $updated = false;
    foreach ($store['orders'] as &$ord) {
        if ($ord['order_ref'] === $ref) {
            if ($new_status !== null) $ord['order_status'] = $new_status;
            if ($new_payment !== null) $ord['payment_status'] = $new_payment;
            $updated = true;
            break;
        }
    }
    if ($updated) {
        save_json_store($store);
    }

    echo json_encode(['status' => 'success', 'order_ref' => $ref, 'new_status' => $new_status, 'new_payment' => $new_payment]);
    exit;
}
