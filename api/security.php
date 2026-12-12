<?php
/**
 * AU Electronics - Shared security and input-cleaning helpers.
 *
 * Loaded by db.php, so every API endpoint gets:
 *   - hardened session cookies (HttpOnly, SameSite=Lax, Secure on HTTPS)
 *   - basic security headers
 *   - CSRF protection for every request that changes data
 *   - helpers that clean and validate user input before it is stored
 *   - a login throttle that slows down password guessing
 */

if (defined('AU_SECURITY_LOADED')) return;
define('AU_SECURITY_LOADED', true);

/* ------------------------------------------------------------------ */
/* Session and headers                                                 */
/* ------------------------------------------------------------------ */

/** True when the current request arrived over HTTPS. */
function au_is_https() {
    if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') return true;
    return strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}

/** Starts the session with cookies that scripts cannot read and other sites cannot send. */
function au_start_secure_session() {
    if (session_status() !== PHP_SESSION_NONE || headers_sent()) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    // The school server hosts many sites under one address (/~student/...). A store-specific
    // cookie name and path keeps other sites' sessions from clashing with ours.
    $appPath = str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/api/x.php')));
    session_name('AU_SESSION');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => rtrim($appPath, '/') . '/',
        'secure' => au_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** Headers that stop MIME sniffing, clickjacking and leaking full URLs to other sites. */
function au_send_security_headers() {
    if (headers_sent()) return;
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

/* ------------------------------------------------------------------ */
/* CSRF protection                                                     */
/* ------------------------------------------------------------------ */

/** Returns this session's CSRF token, creating it on first use. */
function csrf_token() {
    if (empty($_SESSION['au_csrf']) || !is_string($_SESSION['au_csrf'])) {
        $_SESSION['au_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['au_csrf'];
}

/**
 * Rejects data-changing requests (POST, PUT, PATCH, DELETE) that do not carry
 * the session's token in the X-CSRF-Token header. Another website cannot read
 * the token, so it cannot make a signed-in visitor's browser change anything.
 * Every response carries the current token so the page can refresh its copy.
 */
function require_csrf_token() {
    $token = csrf_token();
    if (!headers_sent()) header('X-CSRF-Token: ' . $token);

    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if (!in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'], true)) return;
    if (defined('AU_CSRF_EXEMPT')) return; // server-to-server calls (payment webhook)

    $sent = (string)($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if ($sent === '' || !hash_equals($token, $sent)) {
        // 403 (not 419): some Apache versions turn unknown codes such as 419 into 500.
        http_response_code(403);
        echo json_encode([
            'status' => 'error',
            'csrf_failed' => true,
            'message' => 'Your security token expired. Please try again.'
        ]);
        exit;
    }
}

/* ------------------------------------------------------------------ */
/* Input cleaning and validation                                       */
/* ------------------------------------------------------------------ */

/** Length of a string in characters, not bytes. */
function au_strlen($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/** First $max characters of a string (works without the mbstring extension). */
function au_substr($value, $start, $max) {
    return function_exists('mb_substr') ? mb_substr($value, $start, $max, 'UTF-8') : substr($value, $start, $max);
}

/**
 * Cleans one line of text: removes control characters, collapses repeated
 * whitespace into one space and trims both ends.
 */
function clean_text($value) {
    $value = is_scalar($value) ? (string)$value : '';
    $value = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value) ?? '';
    $value = preg_replace('/\s+/u', ' ', $value) ?? '';
    return trim($value);
}

/** Cleans multi-line text (notes, addresses): keeps line breaks, removes other control characters. */
function clean_multiline($value) {
    $value = is_scalar($value) ? (string)$value : '';
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = preg_replace('/[\x00-\x09\x0B-\x1F\x7F]+/u', ' ', $value) ?? '';
    $value = preg_replace('/[ \t]+/u', ' ', $value) ?? '';
    $value = preg_replace('/\n{3,}/', "\n\n", $value) ?? '';
    return trim($value);
}

/** A person's name: letters, spaces, apostrophes, dots and hyphens, 2-100 characters. */
function is_valid_person_name($name) {
    $len = au_strlen($name);
    return $len >= 2 && $len <= 100 && preg_match("/^[\p{L}][\p{L}\p{M} .'-]*$/u", $name) === 1;
}

/**
 * Normalizes a Rwandan mobile number to 07XXXXXXXX.
 * Accepts 07..., 2507..., +250 7... with spaces or dashes. Returns '' when invalid.
 */
function normalize_rw_phone($phone) {
    $digits = preg_replace('/\D+/', '', (string)$phone);
    if (strlen($digits) === 12 && strpos($digits, '2507') === 0) $digits = '0' . substr($digits, 3);
    if (strlen($digits) === 9 && $digits[0] === '7') $digits = '0' . $digits;
    return preg_match('/^07[2389]\d{7}$/', $digits) ? $digits : '';
}

/** A valid email address of at most 128 characters. */
function is_valid_email($email) {
    return au_strlen($email) <= 128 && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/** Password rule for new passwords: 8-72 characters with at least one letter and one number. */
function password_problem($password) {
    if (!is_string($password) || strlen($password) < 8) return 'Your password must be at least 8 characters long.';
    if (strlen($password) > 72) return 'Your password must be 72 characters or fewer.';
    if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        return 'Your password must contain at least one letter and one number.';
    }
    return '';
}

/** Districts the store delivers to (must match the checkout and sign-up forms). */
function allowed_districts() {
    return ['Gasabo', 'Kicukiro', 'Nyarugenge', 'Musanze', 'Rubavu', 'Huye', 'Rwamagana'];
}

/** Sends a JSON error with the given HTTP status and stops. */
function json_fail($status, $message, $extra = []) {
    http_response_code($status);
    echo json_encode(array_merge(['status' => 'error', 'message' => $message], $extra));
    exit;
}

/* ------------------------------------------------------------------ */
/* Login throttling                                                    */
/* ------------------------------------------------------------------ */

const AU_LOGIN_MAX_FAILURES = 5;
const AU_LOGIN_LOCK_MINUTES = 15;

/** Key for one sign-in name, hashed so the table never stores what was typed. */
function login_attempt_key($identifier) {
    return hash('sha256', 'login|' . strtolower(trim((string)$identifier)));
}

/** Minutes left before this sign-in name may try again, or 0 if it is not locked. */
function login_lock_minutes_left($identifier) {
    global $use_mysql, $conn;
    $key = login_attempt_key($identifier);
    $lockedUntil = 0;
    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("SELECT UNIX_TIMESTAMP(`locked_until`) AS `until_ts` FROM `au_login_attempts` WHERE `attempt_key` = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $key);
            if ($stmt->execute()) {
                $row = $stmt->get_result()->fetch_assoc();
                $lockedUntil = (int)($row['until_ts'] ?? 0);
            }
        }
    } else {
        $lockedUntil = (int)($_SESSION['au_login_locks'][$key]['until'] ?? 0);
    }
    $left = $lockedUntil - time();
    return $left > 0 ? (int)ceil($left / 60) : 0;
}

/** Records a failed sign-in; the fifth failure in a row locks the name for 15 minutes. */
function record_login_failure($identifier) {
    global $use_mysql, $conn;
    $key = login_attempt_key($identifier);
    if ($use_mysql && $conn) {
        $max = AU_LOGIN_MAX_FAILURES;
        $minutes = AU_LOGIN_LOCK_MINUTES;
        // A finished lock starts a fresh count.
        $stmt = $conn->prepare("INSERT INTO `au_login_attempts` (`attempt_key`, `failures`, `locked_until`) VALUES (?, 1, NULL)
            ON DUPLICATE KEY UPDATE
                `failures` = IF(`locked_until` IS NOT NULL AND `locked_until` <= NOW(), 1, `failures` + 1),
                `locked_until` = IF(`locked_until` IS NOT NULL AND `locked_until` <= NOW(), NULL,
                                    IF(`failures` >= ?, NOW() + INTERVAL ? MINUTE, `locked_until`))");
        if ($stmt) {
            $stmt->bind_param('sii', $key, $max, $minutes);
            $stmt->execute();
        }
        return;
    }
    $entry = $_SESSION['au_login_locks'][$key] ?? ['failures' => 0, 'until' => 0];
    if ($entry['until'] && $entry['until'] <= time()) $entry = ['failures' => 0, 'until' => 0];
    $entry['failures']++;
    if ($entry['failures'] >= AU_LOGIN_MAX_FAILURES) $entry['until'] = time() + AU_LOGIN_LOCK_MINUTES * 60;
    $_SESSION['au_login_locks'][$key] = $entry;
}

/** Clears the failure count after a successful sign-in. */
function clear_login_failures($identifier) {
    global $use_mysql, $conn;
    $key = login_attempt_key($identifier);
    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("DELETE FROM `au_login_attempts` WHERE `attempt_key` = ?");
        if ($stmt) {
            $stmt->bind_param('s', $key);
            $stmt->execute();
        }
        return;
    }
    unset($_SESSION['au_login_locks'][$key]);
}
