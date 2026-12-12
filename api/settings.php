<?php
// AU Electronics - Storefront CMS Settings API
// GET: public storefront text and pictures (coupon list only for staff).
// GET ?action=coupon&code=X: check one coupon code.
// PUT/POST: staff only, saves the storefront settings.
require_once __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? trim($_GET['action']) : '';

if ($method === 'GET') {
    if ($action === 'coupon') {
        $coupon = find_active_coupon($_GET['code'] ?? '');
        if (!$coupon) {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'This coupon code is not valid.']);
            exit;
        }
        echo json_encode(['status' => 'success', 'coupon' => [
            'code' => strtoupper(trim((string)$coupon['code'])),
            'type' => ($coupon['type'] ?? '') === 'percent' ? 'percent' : 'fixed',
            'value' => max(0, (int)($coupon['value'] ?? 0)),
            'product_id' => (string)($coupon['product_id'] ?? ''),
            'free_delivery' => !empty($coupon['free_delivery'])
        ]]);
        exit;
    }
    $settings = get_site_settings();
    // Coupon codes are private: only staff can list them.
    if (!is_admin_authenticated()) unset($settings['coupons']);
    echo json_encode([
        'status' => 'success',
        'settings' => $settings
    ]);
    exit;
}

if ($method === 'PUT' || $method === 'POST') {
    if (!is_admin_authenticated()) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Admin authorization required to edit site settings.']);
        exit;
    }

    if ($action === 'reset') {
        $new_settings = default_site_settings();
    } else {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input || !is_array($input)) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid settings payload.']);
            exit;
        }
        // Coupons are checked strictly because the order API trusts them for prices.
        if (isset($input['coupons'])) {
            if (!is_array($input['coupons'])) json_fail(400, 'Coupons must be a list.');
            $clean_coupons = [];
            foreach ($input['coupons'] as $coupon) {
                $code = strtoupper(clean_text($coupon['code'] ?? ''));
                $type = ($coupon['type'] ?? '') === 'percent' ? 'percent' : 'fixed';
                $value = filter_var($coupon['value'] ?? null, FILTER_VALIDATE_INT);
                if (!preg_match('/^[A-Z0-9_-]{3,32}$/', $code)) json_fail(400, 'Coupon codes must be 3-32 letters, numbers, dashes or underscores.');
                if ($value === false || $value < 1 || ($type === 'percent' && $value > 100) || $value > 100000000) {
                    json_fail(400, "Coupon $code needs a value between 1 and " . ($type === 'percent' ? '100%.' : '100,000,000 RWF.'));
                }
                $clean_coupons[] = [
                    'code' => $code, 'type' => $type, 'value' => $value,
                    'active' => !empty($coupon['active']),
                    'product_id' => clean_text($coupon['product_id'] ?? ''),
                    'free_delivery' => !empty($coupon['free_delivery'])
                ];
            }
            $input['coupons'] = $clean_coupons;
        }
        $current = get_site_settings();
        $new_settings = array_replace_recursive($current, $input);
        // Replace arrays cleanly if explicitly provided (e.g., heroSlides, categoryCards, coupons)
        foreach (['heroSlides', 'categoryCards', 'coupons'] as $arrKey) {
            if (isset($input[$arrKey]) && is_array($input[$arrKey])) {
                $new_settings[$arrKey] = $input[$arrKey];
            }
        }
    }

    $encoded = json_encode($new_settings, JSON_UNESCAPED_SLASHES);

    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("INSERT INTO `au_site_settings` (`setting_key`, `setting_value`) VALUES ('storefront', ?) ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)");
        $stmt->bind_param("s", $encoded);
        if (!$stmt->execute()) {
            error_log('AU Electronics: settings save failed: ' . $stmt->error);
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'The site settings could not be saved. Please try again.']);
            exit;
        }
    }

    $store = get_json_store();
    $store['settings'] = $new_settings;
    save_json_store($store);

    echo json_encode([
        'status' => 'success',
        'settings' => $new_settings
    ]);
    exit;
}
