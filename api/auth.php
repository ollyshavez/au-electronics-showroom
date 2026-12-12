<?php
/**
 * AU Electronics - Authentication, user accounts and profile API.
 *
 * GET    api/auth.php                      current session (user, is_admin)
 * GET    api/auth.php?action=my_orders     signed-in customer's orders
 * GET    api/auth.php?action=users         staff: list accounts
 * POST   api/auth.php?action=register      create a customer account
 * POST   api/auth.php?action=login         sign in with email or phone
 * POST   api/auth.php?action=logout        sign out
 * PUT    api/auth.php                      signed-in user updates own profile
 * PUT    api/auth.php?action=admin_update_user   staff: change role or status
 * DELETE api/auth.php?id=N                 staff: delete an account
 *
 * Every POST/PUT/DELETE must carry the CSRF token (checked in db.php).
 */
require_once __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? clean_text($_GET['action']) : '';

/** The account fields that are safe to send to the browser (never the password hash). */
function sanitize_user($u) {
    return [
        'id' => (int)$u['id'],
        'full_name' => $u['full_name'],
        'email' => $u['email'],
        'phone' => $u['phone'],
        'role' => $u['role'],
        'status' => $u['status'] ?? 'active',
        'district' => $u['district'] ?? 'Gasabo',
        'address' => $u['address'] ?? '',
        'created_at' => $u['created_at'] ?? ''
    ];
}

/** Loads one account by id from MySQL or the JSON fallback store. */
function find_user_by_id($id) {
    global $use_mysql, $conn;
    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("SELECT * FROM `au_users` WHERE `id` = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }
    foreach (get_json_store()['users'] as $u) {
        if ((int)$u['id'] === (int)$id) return $u;
    }
    return null;
}

/** Ends the signed-in session and issues a fresh session id. */
function end_user_session() {
    unset($_SESSION['au_user'], $_SESSION['au_admin']);
    session_regenerate_id(true);
}

/** Reads the JSON request body as an array. */
function read_json_body() {
    $input = json_decode(file_get_contents('php://input'), true);
    return is_array($input) ? $input : [];
}

/**
 * Cleans and validates profile fields shared by sign-up and profile editing.
 * Returns [cleanFields, errorMessage].
 */
function validate_profile_fields($input) {
    $full_name = clean_text($input['full_name'] ?? '');
    $phone = normalize_rw_phone($input['phone'] ?? '');
    $district = clean_text($input['district'] ?? 'Gasabo');
    $address = clean_text($input['address'] ?? '');

    if (!is_valid_person_name($full_name)) {
        return [null, 'Please enter your full name (2-100 letters; spaces, apostrophes and hyphens are allowed).'];
    }
    if ($phone === '') {
        return [null, 'Please enter a valid MTN or Airtel number, for example 078 123 4567.'];
    }
    if (!in_array($district, allowed_districts(), true)) {
        return [null, 'Please choose a district from the list.'];
    }
    if (au_strlen($address) > 255) {
        return [null, 'The street or landmark must be 255 characters or fewer.'];
    }
    return [compact('full_name', 'phone', 'district', 'address'), ''];
}

/** True when another account (other than $exceptId) already uses this phone number. */
function phone_in_use($phone, $exceptId = 0) {
    global $use_mysql, $conn;
    $core = substr($phone, -9);
    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("SELECT `id` FROM `au_users` WHERE RIGHT(REPLACE(REPLACE(REPLACE(`phone`, ' ', ''), '-', ''), '+', ''), 9) = ? AND `id` <> ? LIMIT 1");
        $stmt->bind_param("si", $core, $exceptId);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
    foreach (get_json_store()['users'] as $u) {
        if ((int)$u['id'] !== (int)$exceptId && substr(preg_replace('/\D+/', '', $u['phone'] ?? ''), -9) === $core) return true;
    }
    return false;
}

/* ================================================================== */
/* GET                                                                 */
/* ================================================================== */
if ($method === 'GET') {
    if ($action === 'my_orders') {
        $u = $_SESSION['au_user'] ?? null;
        if (!$u) json_fail(401, 'Please sign in to view your orders.');
        $uid = (int)$u['id'];
        $uemail = strtolower(trim($u['email']));
        $orders = [];

        if ($use_mysql && $conn) {
            $stmt = $conn->prepare("SELECT * FROM `au_orders` WHERE `user_id` = ? OR LOWER(`customer_email`) = ? ORDER BY `created_at` DESC");
            $stmt->bind_param("is", $uid, $uemail);
            $stmt->execute();
            $res = $stmt->get_result();
            $items_stmt = $conn->prepare("SELECT * FROM `au_order_items` WHERE `order_id` = ?");
            while ($row = $res->fetch_assoc()) {
                $oid = (int)$row['id'];
                $items_stmt->bind_param("i", $oid);
                $items_stmt->execute();
                $row['items'] = $items_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
                $orders[] = $row;
            }
        } else {
            foreach (get_json_store()['orders'] as $o) {
                if ((isset($o['user_id']) && (int)$o['user_id'] === $uid) || strtolower($o['customer_email'] ?? '') === $uemail) {
                    $orders[] = $o;
                }
            }
        }

        echo json_encode(['status' => 'success', 'orders' => $orders]);
        exit;
    }

    if ($action === 'users') {
        if (!is_admin_authenticated()) json_fail(403, 'Admin access required.');
        $users = [];
        if ($use_mysql && $conn) {
            $res = $conn->query("SELECT `id`, `full_name`, `email`, `phone`, `role`, `status`, `district`, `address`, `created_at` FROM `au_users` ORDER BY `id` ASC");
            while ($row = $res->fetch_assoc()) $users[] = sanitize_user($row);
        } else {
            foreach (get_json_store()['users'] as $u) $users[] = sanitize_user($u);
        }
        echo json_encode(['status' => 'success', 'users' => $users]);
        exit;
    }

    // Default: current session. An account that was deleted or deactivated is signed out here.
    if (!empty($_SESSION['au_user'])) {
        $fresh = find_user_by_id((int)$_SESSION['au_user']['id']);
        if (!$fresh || ($fresh['status'] ?? 'active') !== 'active') {
            end_user_session();
        } else {
            $_SESSION['au_user'] = sanitize_user($fresh);
        }
    }
    echo json_encode([
        'status' => 'success',
        'user' => $_SESSION['au_user'] ?? null,
        'is_admin' => is_admin_authenticated()
    ]);
    exit;
}

/* ================================================================== */
/* POST: register, login, logout                                       */
/* ================================================================== */
if ($method === 'POST') {
    $input = read_json_body();
    $act = $action ?: clean_text($input['action'] ?? '');

    if ($act === 'logout') {
        end_user_session();
        echo json_encode(['status' => 'success', 'message' => 'Signed out successfully.']);
        exit;
    }

    if ($act === 'register') {
        [$fields, $problem] = validate_profile_fields($input);
        if ($problem) json_fail(400, $problem);
        $email = strtolower(clean_text($input['email'] ?? ''));
        $password = $input['password'] ?? '';

        if (!is_valid_email($email)) json_fail(400, 'Please enter a valid email address.');
        if ($problem = password_problem($password)) json_fail(400, $problem);
        if (isset($input['password_confirm']) && $input['password_confirm'] !== $password) {
            json_fail(400, 'The two passwords do not match.');
        }
        if (empty($input['accept_terms'])) {
            json_fail(400, 'Please accept the Terms & Conditions and Privacy Policy to create an account.');
        }
        if (phone_in_use($fields['phone'])) {
            json_fail(409, 'An account with this phone number already exists. Please sign in instead.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'customer';
        $status = 'active';
        $terms_at = date('Y-m-d H:i:s');
        extract($fields); // $full_name, $phone, $district, $address

        if ($use_mysql && $conn) {
            $chk = $conn->prepare("SELECT `id` FROM `au_users` WHERE LOWER(`email`) = ? LIMIT 1");
            $chk->bind_param("s", $email);
            $chk->execute();
            if ($chk->get_result()->num_rows > 0) json_fail(409, 'An account with this email already exists. Please sign in instead.');

            $stmt = $conn->prepare("INSERT INTO `au_users` (`full_name`, `email`, `phone`, `password_hash`, `role`, `status`, `district`, `address`, `terms_accepted_at`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssss", $full_name, $email, $phone, $hash, $role, $status, $district, $address, $terms_at);
            if (!$stmt->execute()) {
                error_log('AU Electronics: registration failed: ' . $stmt->error);
                json_fail(500, 'We could not create your account. Please try again.');
            }
            $new_id = $conn->insert_id;
        } else {
            $store = get_json_store();
            foreach ($store['users'] as $eu) {
                if (strtolower($eu['email']) === $email) json_fail(409, 'An account with this email already exists. Please sign in instead.');
            }
            $new_id = max(array_merge([0], array_map(fn($eu) => (int)$eu['id'], $store['users']))) + 1;
            $store['users'][] = [
                'id' => $new_id, 'full_name' => $full_name, 'email' => $email, 'phone' => $phone,
                'password_hash' => $hash, 'role' => $role, 'status' => $status, 'district' => $district,
                'address' => $address, 'terms_accepted_at' => $terms_at, 'created_at' => $terms_at
            ];
            if (!save_json_store($store)) json_fail(500, 'We could not create your account. Please try again.');
        }

        $user_obj = sanitize_user([
            'id' => $new_id, 'full_name' => $full_name, 'email' => $email, 'phone' => $phone,
            'role' => $role, 'status' => $status, 'district' => $district, 'address' => $address,
            'created_at' => $terms_at
        ]);
        session_regenerate_id(true); // new session id after sign-in prevents session fixation
        unset($_SESSION['au_admin']);
        $_SESSION['au_user'] = $user_obj;
        echo json_encode(['status' => 'success', 'user' => $user_obj, 'is_admin' => false]);
        exit;
    }

    if ($act === 'login') {
        $identifier = strtolower(clean_text($input['email'] ?? ($input['identifier'] ?? '')));
        $password = $input['password'] ?? '';
        if ($identifier === '' || !is_string($password) || $password === '') {
            json_fail(400, 'Please enter your email or phone number and your password.');
        }
        if (au_strlen($identifier) > 128 || strlen($password) > 200) json_fail(400, 'Incorrect email/phone or password.');

        // Throttle: after 5 wrong passwords the account name is locked for 15 minutes.
        if ($minutes = login_lock_minutes_left($identifier)) {
            json_fail(429, "Too many failed sign-in attempts. Please wait $minutes minute" . ($minutes === 1 ? '' : 's') . ' and try again.');
        }

        $phone_core = substr(normalize_rw_phone($identifier), -9);
        $found = null;
        if ($use_mysql && $conn) {
            $stmt = $conn->prepare("SELECT * FROM `au_users` WHERE LOWER(`email`) = ? OR (? <> '' AND RIGHT(REPLACE(REPLACE(REPLACE(`phone`, ' ', ''), '-', ''), '+', ''), 9) = ?) LIMIT 1");
            $stmt->bind_param("sss", $identifier, $phone_core, $phone_core);
            $stmt->execute();
            $found = $stmt->get_result()->fetch_assoc() ?: null;
        } else {
            foreach (get_json_store()['users'] as $u) {
                $stored_core = substr(preg_replace('/\D+/', '', $u['phone'] ?? ''), -9);
                if (strtolower($u['email']) === $identifier || ($phone_core !== '' && $stored_core === $phone_core)) {
                    $found = $u;
                    break;
                }
            }
        }

        // Same message and similar timing whether the account exists or not,
        // so the form does not reveal which emails or phones are registered.
        $hash = $found['password_hash'] ?? '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
        $password_ok = password_verify($password, $hash);
        if (!$found || !$password_ok) {
            record_login_failure($identifier);
            json_fail(401, 'Incorrect email/phone or password.');
        }
        if (($found['status'] ?? 'active') !== 'active') {
            json_fail(403, 'This account has been deactivated. Please contact AU Electronics.');
        }

        clear_login_failures($identifier);
        $clean = sanitize_user($found);
        session_regenerate_id(true); // new session id after sign-in prevents session fixation
        unset($_SESSION['au_admin']);
        $_SESSION['au_user'] = $clean;
        echo json_encode(['status' => 'success', 'user' => $clean, 'is_admin' => is_admin_authenticated()]);
        exit;
    }

    json_fail(400, 'Unknown auth action.');
}

/* ================================================================== */
/* PUT: own profile, or staff changing an account's role / status      */
/* ================================================================== */
if ($method === 'PUT') {
    $input = read_json_body();

    if ($action === 'admin_update_user') {
        if (!is_admin_authenticated()) json_fail(403, 'Admin access required.');
        $uid = (int)($input['id'] ?? 0);
        if ($uid < 1) json_fail(400, 'User ID is required.');
        $target = find_user_by_id($uid);
        if (!$target) json_fail(404, 'This account no longer exists.');

        $role = array_key_exists('role', $input) ? (string)$input['role'] : ($target['role'] ?? 'customer');
        $status = array_key_exists('status', $input) ? (string)$input['status'] : ($target['status'] ?? 'active');
        if (!in_array($role, ['admin', 'customer'], true)) json_fail(400, 'Role must be admin or customer.');
        if (!in_array($status, ['active', 'disabled'], true)) json_fail(400, 'Status must be active or disabled.');
        if ($uid === (int)$_SESSION['au_user']['id'] && ($role !== 'admin' || $status !== 'active')) {
            json_fail(400, 'You cannot remove your own admin access or deactivate your own account.');
        }

        if ($use_mysql && $conn) {
            $stmt = $conn->prepare("UPDATE `au_users` SET `role` = ?, `status` = ? WHERE `id` = ?");
            $stmt->bind_param("ssi", $role, $status, $uid);
            if (!$stmt->execute()) json_fail(500, 'The account could not be updated. Please try again.');
        } else {
            $store = get_json_store();
            foreach ($store['users'] as &$u) {
                if ((int)$u['id'] === $uid) { $u['role'] = $role; $u['status'] = $status; break; }
            }
            unset($u);
            if (!save_json_store($store)) json_fail(500, 'The account could not be updated. Please try again.');
        }
        echo json_encode(['status' => 'success', 'message' => 'User updated.']);
        exit;
    }

    // A signed-in user updates their own profile.
    $u = $_SESSION['au_user'] ?? null;
    if (!$u) json_fail(401, 'Please sign in first.');
    $uid = (int)$u['id'];
    [$fields, $problem] = validate_profile_fields(array_merge($u, $input));
    if ($problem) json_fail(400, $problem);
    if (phone_in_use($fields['phone'], $uid)) json_fail(409, 'Another account already uses this phone number.');
    extract($fields);

    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("UPDATE `au_users` SET `full_name` = ?, `phone` = ?, `district` = ?, `address` = ? WHERE `id` = ?");
        $stmt->bind_param("ssssi", $full_name, $phone, $district, $address, $uid);
        if (!$stmt->execute()) json_fail(500, 'Your profile could not be saved. Please try again.');
    } else {
        $store = get_json_store();
        foreach ($store['users'] as &$su) {
            if ((int)$su['id'] === $uid) {
                $su = array_merge($su, $fields);
                break;
            }
        }
        unset($su);
        if (!save_json_store($store)) json_fail(500, 'Your profile could not be saved. Please try again.');
    }

    $_SESSION['au_user'] = array_merge($u, $fields);
    echo json_encode(['status' => 'success', 'user' => $_SESSION['au_user']]);
    exit;
}

/* ================================================================== */
/* DELETE: staff deletes an account                                    */
/* ================================================================== */
if ($method === 'DELETE') {
    if (!is_admin_authenticated()) json_fail(403, 'Admin access required.');
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    if ($id < 1) json_fail(400, 'User ID is required.');
    if ((int)$_SESSION['au_user']['id'] === $id) json_fail(400, 'You cannot delete the account you are signed in with.');

    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("DELETE FROM `au_users` WHERE `id` = ?");
        $stmt->bind_param("i", $id);
        if (!$stmt->execute()) json_fail(500, 'The account could not be deleted. Please try again.');
        if ($stmt->affected_rows < 1) json_fail(404, 'This account no longer exists.');
    } else {
        $store = get_json_store();
        $store['users'] = array_values(array_filter($store['users'], fn($u) => (int)$u['id'] !== $id));
        if (!save_json_store($store)) json_fail(500, 'The account could not be deleted. Please try again.');
    }

    echo json_encode(['status' => 'success', 'message' => 'User deleted.']);
    exit;
}

json_fail(405, 'Method not allowed.');
