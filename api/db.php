<?php
/*
 * AI assistance: AI assisted with database connection setup and the supporting
 * database operations used by order and payment processing.
 */
// AU Electronics - Database Connection, Auto-Migration & Hybrid Storage Layer
require_once __DIR__ . '/security.php';
// The store runs on Kigali time (UTC+2, no daylight saving) in both PHP and MySQL.
date_default_timezone_set('Africa/Kigali');
au_start_secure_session();
au_send_security_headers();

if (!defined('AU_NO_JSON_HEADER')) {
    header('Content-Type: application/json; charset=utf-8');
    // The store and its API share one origin, so no cross-site (CORS) access is granted.
    // The Vite dev server is the one exception, and only on this computer.
    $origin = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
    if (preg_match('#^http://(localhost|127\.0\.0\.1):5173$#', $origin)) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
        header('Access-Control-Expose-Headers: X-CSRF-Token');
        header('Vary: Origin');
    }
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Every data-changing request must carry this session's CSRF token.
require_csrf_token();

// Live servers keep their credentials in config.local.php (see config.sample.php).
// Without that file the XAMPP defaults apply and the JSON store is the fallback.
$config_file = __DIR__ . '/config.local.php';
$au_config = is_file($config_file) ? (array)(require $config_file) : [];
$db_required = !empty($au_config['db_name']);

$host = $au_config['db_host'] ?? 'localhost';
$user = $au_config['db_user'] ?? 'root';
$pass = $au_config['db_pass'] ?? '';
$dbname = $db_required ? $au_config['db_name'] : 'au_electronics';

$conn = null;
$use_mysql = false;

// PHP 8.1+ throws on SQL errors by default; this code checks return values.
mysqli_report(MYSQLI_REPORT_OFF);

try {
    $mysqli = @new mysqli($host, $user, $pass, $dbname);
    if (!$mysqli->connect_error) {
        $mysqli->set_charset('utf8mb4');
        $mysqli->query("SET time_zone = '+02:00'");
        $conn = $mysqli;
        $use_mysql = true;
    }
} catch (Exception $e) {
    $use_mysql = false;
}

// A configured store must never accept orders it cannot keep.
if ($db_required) {
    $schema_ready = $use_mysql && ($probe = $conn->query("SHOW TABLES LIKE 'au_orders'")) && $probe->num_rows === 1;
    if (!$schema_ready) {
        error_log('AU Electronics: ' . ($use_mysql ? 'database tables are missing' : 'database connection failed'));
        http_response_code(503);
        echo json_encode(['status' => 'error', 'message' => 'The store is temporarily unavailable. Please try again shortly.']);
        exit;
    }
}

$data_dir = __DIR__ . '/data';
if (!file_exists($data_dir)) {
    @mkdir($data_dir, 0777, true);
}
$store_file = $data_dir . '/store.json';

function default_site_settings() {
    return [
        'announcementBadge' => 'BEYOND THE BEST',
        'announcement' => 'Your technology destination in Kigali, Rwanda',
        'brandName' => 'AU Electronics',
        'logo' => 'public/assets/au-electronics-logo.png',
        'heroSlides' => [
            [
                'id' => '01',
                'eyebrow' => 'THE NEXT CHAPTER OF TECHNOLOGY',
                'titleTop' => 'AU Electronics.',
                'titleHighlight' => "Beyond the\nBest.",
                'copy' => 'Extraordinary technology. Everyday possibilities. Discover phones, electronics and accessories that move your world forward.',
                'image' => 'public/assets/clean-hero-phones.jpg',
                'ctaText' => 'Explore Products',
                'ctaCategory' => 'all'
            ],
            [
                'id' => '02',
                'eyebrow' => 'WORKSTATIONS & CREATOR SERIES',
                'titleTop' => 'Power & Poise.',
                'titleHighlight' => "Built to\nMove.",
                'copy' => 'Explore laptops, tablets and Wi-Fi equipment. Contact AU Electronics to confirm availability and warranty terms for a specific item.',
                'image' => 'public/assets/clean-laptop-scene.jpg',
                'ctaText' => 'Explore Laptops',
                'ctaCategory' => 'laptops'
            ]
        ],
        'categoriesHeading' => [
            'kicker' => 'FIND YOUR EVERYDAY EXTRAORDINARY',
            'title' => 'Your world. Upgraded.'
        ],
        'categoryCards' => [
            [
                'key' => 'phones',
                'title' => 'Phones',
                'subtitle' => 'A world in your hands.',
                'image' => 'public/assets/cat-phone-full.png',
                'filterCategory' => 'phones'
            ],
            [
                'key' => 'electronics',
                'title' => 'Electronics',
                'subtitle' => 'Laptops, tablets and Wi-Fi routers.',
                'image' => 'public/assets/cat-laptop-full.png',
                'filterCategory' => 'electronics-hub'
            ],
            [
                'key' => 'accessories',
                'title' => 'Accessories',
                'subtitle' => 'The finishing touch.',
                'image' => 'public/assets/cat-headphones-full.png',
                'filterCategory' => 'accessories'
            ]
        ],
        'showcase' => [
            'eyebrow' => 'LIGHT ON WEIGHT. BIG ON POSSIBILITY.',
            'title' => "Made to go\nfurther.",
            'copy' => 'From the first idea to the final detail. Discover a new perspective on work, creativity and everything in between.',
            'image' => 'public/assets/clean-laptop-scene.jpg',
            'ctaText' => 'Explore Laptops',
            'ctaCategory' => 'laptops',
        ],
        'campaign' => [
            'kicker' => 'SOMETHING TO LOOK FORWARD TO',
            'title' => 'The next great thing starts here.',
            'copy' => 'Ask the AU Electronics team about current stock and new arrivals.',
            'ctaText' => 'Ask about new arrivals'
        ],
        'contact' => [
            'address' => 'KN 48 Street, Kigali, Rwanda',
            'phone' => '0787 485 447',
            'whatsapp' => '250787485447',
            'email' => 'support@auelectronics.rw',
            'instagram' => 'https://www.instagram.com/au_electronicis/',
            'tiktok' => 'https://www.tiktok.com/@au_electronics'
        ],
        'coupons' => []
    ];
}

function lock_json_store() {
    global $store_file;
    $lock = @fopen($store_file . '.lock', 'c');
    if ($lock && !flock($lock, LOCK_EX)) {
        fclose($lock);
        return null;
    }
    return $lock;
}

function unlock_json_store($lock) {
    if (is_resource($lock)) {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

function get_json_store($lockHeld = false) {
    global $store_file;
    $lock = $lockHeld ? null : lock_json_store();
    $data = [
        'products' => [],
        'orders' => [],
        'users' => [],
        'settings' => default_site_settings()
    ];
    if (file_exists($store_file)) {
        $content = file_get_contents($store_file);
        $decoded = json_decode($content, true);
        if (is_array($decoded)) {
            $data = array_merge($data, $decoded);
        }
    }
    if (!$lockHeld) unlock_json_store($lock);
    if (empty($data['settings'])) {
        $data['settings'] = default_site_settings();
        save_json_store($data);
    }
    return $data;
}

function save_json_store($data, $lockHeld = false) {
    global $store_file, $db_required;
    if ($db_required) return true; // MySQL is the only store on a configured server.
    $lock = $lockHeld ? null : lock_json_store();
    $saved = @file_put_contents($store_file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX) !== false;
    if (!$lockHeld) unlock_json_store($lock);
    return $saved;
}

// Auto-migrate schema & seed storefront settings safely on MySQL
if ($use_mysql && $conn) {
    $conn->query("CREATE TABLE IF NOT EXISTS `au_users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `full_name` VARCHAR(128) NOT NULL,
        `email` VARCHAR(128) UNIQUE NOT NULL,
        `phone` VARCHAR(32) NOT NULL,
        `password_hash` VARCHAR(255) NOT NULL,
        `role` VARCHAR(24) NOT NULL DEFAULT 'customer',
        `district` VARCHAR(64) DEFAULT 'Gasabo',
        `address` TEXT,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    $conn->query("CREATE TABLE IF NOT EXISTS `au_site_settings` (
        `setting_key` VARCHAR(64) PRIMARY KEY,
        `setting_value` LONGTEXT NOT NULL,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // Add user_id column to orders if missing
    $col_check = $conn->query("SHOW COLUMNS FROM `au_orders` LIKE 'user_id'");
    if ($col_check && $col_check->num_rows === 0) {
        $conn->query("ALTER TABLE `au_orders` ADD COLUMN `user_id` INT NULL AFTER `id`");
    }

    $stock_verified_check = $conn->query("SHOW COLUMNS FROM `au_products` LIKE 'stock_verified'");
    if ($stock_verified_check && $stock_verified_check->num_rows === 0) {
        $conn->query("ALTER TABLE `au_products` ADD COLUMN `stock_verified` TINYINT(1) NOT NULL DEFAULT 0 AFTER `stock`");
    }

    $variants_check = $conn->query("SHOW COLUMNS FROM `au_products` LIKE 'variants_json'");
    if ($variants_check && $variants_check->num_rows === 0) {
        $conn->query("ALTER TABLE `au_products` ADD COLUMN `variants_json` LONGTEXT NULL AFTER `stock_verified`");
    }
    $compare_price_check = $conn->query("SHOW COLUMNS FROM `au_products` LIKE 'compare_at_price'");
    if ($compare_price_check && $compare_price_check->num_rows === 0) {
        $conn->query("ALTER TABLE `au_products` ADD COLUMN `compare_at_price` INT NULL AFTER `price`");
    }
    $variant_item_check = $conn->query("SHOW COLUMNS FROM `au_order_items` LIKE 'variant_id'");
    if ($variant_item_check && $variant_item_check->num_rows === 0) {
        $conn->query("ALTER TABLE `au_order_items` ADD COLUMN `variant_id` VARCHAR(96) NULL AFTER `product_id`");
    }

    $nardo_link_check = $conn->query("SHOW COLUMNS FROM `au_orders` LIKE 'nardo_link_code'");
    if ($nardo_link_check && $nardo_link_check->num_rows === 0) {
        $conn->query("ALTER TABLE `au_orders` ADD COLUMN `nardo_link_code` VARCHAR(128) NULL");
    }
    $nardo_session_check = $conn->query("SHOW COLUMNS FROM `au_orders` LIKE 'nardo_session_id'");
    if ($nardo_session_check && $nardo_session_check->num_rows === 0) {
        $conn->query("ALTER TABLE `au_orders` ADD COLUMN `nardo_session_id` VARCHAR(128) NULL");
    }

    // The store owner has confirmed the current catalog is available for sale.
    // Apply this once so later admin stock changes remain authoritative.
    $conn->query("CREATE TABLE IF NOT EXISTS `au_app_migrations` (
        `migration_key` VARCHAR(100) PRIMARY KEY,
        `applied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $stock_migration = $conn->query("SELECT `migration_key` FROM `au_app_migrations` WHERE `migration_key` = '20261206_confirm_current_catalog_stock' LIMIT 1");
    $products_table = $conn->query("SHOW TABLES LIKE 'au_products'");
    if ($stock_migration && $stock_migration->num_rows === 0 && $products_table && $products_table->num_rows > 0) {
        $stock_column = $conn->query("SHOW COLUMNS FROM `au_products` LIKE 'stock_verified'");
        if ($stock_column && $stock_column->num_rows > 0) {
            $conn->query("UPDATE `au_products` SET `stock_verified` = 1 WHERE `stock` > 0");
            $conn->query("INSERT IGNORE INTO `au_app_migrations` (`migration_key`) VALUES ('20261206_confirm_current_catalog_stock')");
        }
    }

    // Image links and specs are often longer than the original 255 characters.
    $long_text_migration = $conn->query("SELECT `migration_key` FROM `au_app_migrations` WHERE `migration_key` = '20261211_long_product_text' LIMIT 1");
    if ($long_text_migration && $long_text_migration->num_rows === 0) {
        if ($conn->query("ALTER TABLE `au_products` MODIFY `image` TEXT NOT NULL, MODIFY `specs` TEXT NOT NULL")) {
            $conn->query("INSERT IGNORE INTO `au_app_migrations` (`migration_key`) VALUES ('20261211_long_product_text')");
        }
    }

    // Sign-in throttling: failed attempts per (hashed) email or phone.
    $conn->query("CREATE TABLE IF NOT EXISTS `au_login_attempts` (
        `attempt_key` CHAR(64) PRIMARY KEY,
        `failures` INT NOT NULL DEFAULT 0,
        `locked_until` DATETIME NULL,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

    // Account status lets staff deactivate an account; terms_accepted_at records consent at sign-up.
    $status_col = $conn->query("SHOW COLUMNS FROM `au_users` LIKE 'status'");
    if ($status_col && $status_col->num_rows === 0) {
        $conn->query("ALTER TABLE `au_users` ADD COLUMN `status` VARCHAR(16) NOT NULL DEFAULT 'active' AFTER `role`");
    }
    $terms_col = $conn->query("SHOW COLUMNS FROM `au_users` LIKE 'terms_accepted_at'");
    if ($terms_col && $terms_col->num_rows === 0) {
        $conn->query("ALTER TABLE `au_users` ADD COLUMN `terms_accepted_at` DATETIME NULL AFTER `address`");
    }

    // Referential integrity: order lines belong to an order, an order may belong to a user.
    // Added only when the existing rows already satisfy the rule, so no data is changed.
    $fk_migration = $conn->query("SELECT `migration_key` FROM `au_app_migrations` WHERE `migration_key` = '20261212_foreign_keys' LIMIT 1");
    if ($fk_migration && $fk_migration->num_rows === 0) {
        $orphan_items = $conn->query("SELECT COUNT(*) AS c FROM `au_order_items` i LEFT JOIN `au_orders` o ON o.`id` = i.`order_id` WHERE o.`id` IS NULL");
        $orphan_users = $conn->query("SELECT COUNT(*) AS c FROM `au_orders` o LEFT JOIN `au_users` u ON u.`id` = o.`user_id` WHERE o.`user_id` IS NOT NULL AND u.`id` IS NULL");
        if ($orphan_items && $orphan_users
            && (int)$orphan_items->fetch_assoc()['c'] === 0
            && (int)$orphan_users->fetch_assoc()['c'] === 0) {
            // Foreign keys need InnoDB; convert only tables that use another engine.
            // SHOW statements are used (not information_schema) so only this store's tables are opened.
            foreach (['au_users', 'au_orders', 'au_order_items'] as $fk_table) {
                $engine_res = $conn->query("SHOW TABLE STATUS LIKE '$fk_table'");
                $engine_row = $engine_res ? $engine_res->fetch_assoc() : null;
                if ($engine_row && strcasecmp((string)$engine_row['Engine'], 'InnoDB') !== 0) {
                    $conn->query("ALTER TABLE `$fk_table` ENGINE=InnoDB");
                }
            }
            $has_fk = static function ($table, $name) use ($conn) {
                $res = $conn->query("SHOW CREATE TABLE `$table`");
                $row = $res ? $res->fetch_row() : null;
                return $row && strpos((string)$row[1], "CONSTRAINT `$name` FOREIGN KEY") !== false;
            };
            $ok_items = $has_fk('au_order_items', 'fk_order_items_order') || $conn->query("ALTER TABLE `au_order_items` ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `au_orders`(`id`) ON DELETE CASCADE");
            $ok_users = $has_fk('au_orders', 'fk_orders_user') || $conn->query("ALTER TABLE `au_orders` ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `au_users`(`id`) ON DELETE SET NULL");
            if ($ok_items && $ok_users) {
                $conn->query("INSERT IGNORE INTO `au_app_migrations` (`migration_key`) VALUES ('20261212_foreign_keys')");
            } else {
                error_log('AU Electronics: foreign key migration skipped: ' . $conn->error);
            }
        }
    }

    // Keep the first iPhone option set and initial sale prices consistent across MySQL and JSON.
    $catalog_migration = $conn->query("SELECT `migration_key` FROM `au_app_migrations` WHERE `migration_key` = '20261206_iphone_options_and_sale_prices' LIMIT 1");
    if ($catalog_migration && $catalog_migration->num_rows === 0) {
        $catalog_store = get_json_store();
        $catalog_stmt = $conn->prepare("UPDATE `au_products` SET `price` = ?, `stock` = ?, `compare_at_price` = ?, `variants_json` = ? WHERE `id` = ?");
        if ($catalog_stmt) {
            foreach (($catalog_store['products'] ?? []) as $catalog_product) {
                if (empty($catalog_product['variants']) && empty($catalog_product['compare_at_price'])) continue;
                $catalog_price = (int)($catalog_product['price'] ?? 0);
                $catalog_stock = (int)($catalog_product['stock'] ?? 0);
                $catalog_compare = !empty($catalog_product['compare_at_price']) ? (int)$catalog_product['compare_at_price'] : null;
                $variants_json = !empty($catalog_product['variants']) ? json_encode($catalog_product['variants'], JSON_UNESCAPED_SLASHES) : null;
                $catalog_id = (string)$catalog_product['id'];
                $catalog_stmt->bind_param('iiiss', $catalog_price, $catalog_stock, $catalog_compare, $variants_json, $catalog_id);
                $catalog_stmt->execute();
            }
            $conn->query("INSERT IGNORE INTO `au_app_migrations` (`migration_key`) VALUES ('20261206_iphone_options_and_sale_prices')");
        }
    }

    // Carry the privately repaired JSON accounts into MySQL once when the DB is available.
    $account_migration = $conn->query("SELECT `migration_key` FROM `au_app_migrations` WHERE `migration_key` = '20261206_sync_login_accounts' LIMIT 1");
    if ($account_migration && $account_migration->num_rows === 0) {
        $account_store = get_json_store();
        $account_emails = ['admin@auelectronics.rw', 'customer@auelectronics.rw'];
        foreach ($account_emails as $account_email) {
            $account = null;
            foreach (($account_store['users'] ?? []) as $stored_user) {
                if (strtolower(trim($stored_user['email'] ?? '')) === $account_email) {
                    $account = $stored_user;
                    break;
                }
            }
            if (!$account || empty($account['password_hash'])) continue;

            $account_name = (string)($account['full_name'] ?? '');
            $account_hash = (string)$account['password_hash'];
            $account_role = $account_email === 'admin@auelectronics.rw' ? 'admin' : 'customer';
            $account_phone = (string)($account['phone'] ?? '');
            $account_district = (string)($account['district'] ?? 'Gasabo');
            $account_address = (string)($account['address'] ?? '');

            $find_account = $conn->prepare("SELECT `id` FROM `au_users` WHERE LOWER(`email`) = ? LIMIT 1");
            $find_account->bind_param('s', $account_email);
            $find_account->execute();
            $existing_account = $find_account->get_result()->fetch_assoc();
            if ($existing_account) {
                $account_id = (int)$existing_account['id'];
                $update_account = $conn->prepare("UPDATE `au_users` SET `full_name` = ?, `phone` = ?, `password_hash` = ?, `role` = ?, `district` = ?, `address` = ? WHERE `id` = ?");
                $update_account->bind_param('ssssssi', $account_name, $account_phone, $account_hash, $account_role, $account_district, $account_address, $account_id);
                $update_account->execute();
            } else {
                $insert_account = $conn->prepare("INSERT INTO `au_users` (`full_name`, `email`, `phone`, `password_hash`, `role`, `district`, `address`) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $insert_account->bind_param('sssssss', $account_name, $account_email, $account_phone, $account_hash, $account_role, $account_district, $account_address);
                $insert_account->execute();
            }
        }
        $conn->query("INSERT IGNORE INTO `au_app_migrations` (`migration_key`) VALUES ('20261206_sync_login_accounts')");
    }

    // Seed default site settings if missing
    $s_chk = $conn->query("SELECT `setting_key` FROM `au_site_settings` WHERE `setting_key` = 'storefront' LIMIT 1");
    if ($s_chk && $s_chk->num_rows === 0) {
        $json_val = json_encode(default_site_settings(), JSON_UNESCAPED_SLASHES);
        $stmt = $conn->prepare("INSERT INTO `au_site_settings` (`setting_key`, `setting_value`) VALUES ('storefront', ?)");
        $stmt->bind_param("s", $json_val);
        $stmt->execute();
    }

    // Add the Fengqi CC10 coupon once. Later edits or removal in the admin panel are kept.
    // Claiming the marker first means simultaneous requests cannot add it twice.
    if ($conn->query("INSERT IGNORE INTO `au_app_migrations` (`migration_key`) VALUES ('20261211_fengqi_cc10_coupon')") && $conn->affected_rows === 1) {
        $coupon_saved = false;
        $coupon_row = $conn->query("SELECT `setting_value` FROM `au_site_settings` WHERE `setting_key` = 'storefront' LIMIT 1");
        $coupon_settings = $coupon_row && ($row = $coupon_row->fetch_assoc()) ? json_decode($row['setting_value'], true) : null;
        if (is_array($coupon_settings)) {
            $coupon_settings['coupons'] = array_values(is_array($coupon_settings['coupons'] ?? null) ? $coupon_settings['coupons'] : []);
            $coupon_settings['coupons'][] = ['code' => 'HOLIDAY', 'type' => 'percent', 'value' => 90, 'active' => true, 'product_id' => 'fengqi-cc10-magsafe', 'free_delivery' => true];
            $coupon_json = json_encode($coupon_settings, JSON_UNESCAPED_SLASHES);
            $coupon_stmt = $conn->prepare("UPDATE `au_site_settings` SET `setting_value` = ? WHERE `setting_key` = 'storefront'");
            $coupon_stmt->bind_param('s', $coupon_json);
            $coupon_saved = $coupon_stmt->execute();
        }
        if (!$coupon_saved) $conn->query("DELETE FROM `au_app_migrations` WHERE `migration_key` = '20261211_fengqi_cc10_coupon'");
    }

    // The Fengqi coupon is renamed FENGQI99 -> HOLIDAY and gives free delivery (applied once;
    // staff can still edit, untick free delivery or remove it in the coupon editor).
    if ($conn->query("INSERT IGNORE INTO `au_app_migrations` (`migration_key`) VALUES ('20261212_holiday_coupon')") && $conn->affected_rows === 1) {
        $fd_saved = false;
        $fd_row = $conn->query("SELECT `setting_value` FROM `au_site_settings` WHERE `setting_key` = 'storefront' LIMIT 1");
        $fd_settings = $fd_row && ($row = $fd_row->fetch_assoc()) ? json_decode($row['setting_value'], true) : null;
        if (is_array($fd_settings)) {
            foreach ($fd_settings['coupons'] ?? [] as $i => $fd_coupon) {
                if (in_array(strtoupper((string)($fd_coupon['code'] ?? '')), ['FENGQI99', 'HOLIDAY'], true)) {
                    $fd_settings['coupons'][$i]['code'] = 'HOLIDAY';
                    $fd_settings['coupons'][$i]['free_delivery'] = true;
                }
            }
            $fd_json = json_encode($fd_settings, JSON_UNESCAPED_SLASHES);
            $fd_stmt = $conn->prepare("UPDATE `au_site_settings` SET `setting_value` = ? WHERE `setting_key` = 'storefront'");
            $fd_stmt->bind_param('s', $fd_json);
            $fd_saved = $fd_stmt->execute();
        }
        if (!$fd_saved) $conn->query("DELETE FROM `au_app_migrations` WHERE `migration_key` = '20261212_holiday_coupon'");
    }

    // Set the HOLIDAY coupon back to 90% once; later edits in the admin panel are kept.
    if ($conn->query("INSERT IGNORE INTO `au_app_migrations` (`migration_key`) VALUES ('20261213_holiday_90')") && $conn->affected_rows === 1) {
        $conn->query("ALTER TABLE `au_orders` MODIFY `discount` INT DEFAULT 0, MODIFY `total_amount` INT NOT NULL");
        $conn->query("DELETE FROM `au_app_migrations` WHERE `migration_key` = '20261213_holiday_9999_decimal'");
        $h90_saved = false;
        $h90_row = $conn->query("SELECT `setting_value` FROM `au_site_settings` WHERE `setting_key` = 'storefront' LIMIT 1");
        $h90_settings = $h90_row && ($row = $h90_row->fetch_assoc()) ? json_decode($row['setting_value'], true) : null;
        if (is_array($h90_settings)) {
            foreach ($h90_settings['coupons'] ?? [] as $i => $h90_coupon) {
                if (strtoupper((string)($h90_coupon['code'] ?? '')) === 'HOLIDAY') {
                    $h90_settings['coupons'][$i]['value'] = 90;
                }
            }
            $h90_json = json_encode($h90_settings, JSON_UNESCAPED_SLASHES);
            $h90_stmt = $conn->prepare("UPDATE `au_site_settings` SET `setting_value` = ? WHERE `setting_key` = 'storefront'");
            $h90_stmt->bind_param('s', $h90_json);
            $h90_saved = $h90_stmt->execute();
        }
        if (!$h90_saved) $conn->query("DELETE FROM `au_app_migrations` WHERE `migration_key` = '20261213_holiday_90'");
    }

    // Remove records that were inserted by the old demo seeder.
    if ($conn->query("SHOW TABLES LIKE 'au_orders'")->num_rows > 0) {
        $demo_refs = ['AU-2026-8492', 'AU-2026-7319', 'AU-2026-1001'];
        $find_order = $conn->prepare("SELECT `id` FROM `au_orders` WHERE `order_ref` = ?");
        $delete_items = $conn->prepare("DELETE FROM `au_order_items` WHERE `order_id` = ?");
        $delete_order = $conn->prepare("DELETE FROM `au_orders` WHERE `order_ref` = ?");
        foreach ($demo_refs as $demo_ref) {
            $find_order->bind_param("s", $demo_ref);
            $find_order->execute();
            $demo_rows = $find_order->get_result();
            while ($demo_row = $demo_rows->fetch_assoc()) {
                $demo_id = (int)$demo_row['id'];
                $delete_items->bind_param("i", $demo_id);
                $delete_items->execute();
            }
            $delete_order->bind_param("s", $demo_ref);
            $delete_order->execute();
        }
    }
    $delete_demo_customer = $conn->prepare("DELETE FROM `au_users` WHERE `email` = 'customer@auelectronics.rw' AND `role` = 'customer'");
    if ($delete_demo_customer) $delete_demo_customer->execute();

    $product_columns = $conn->query("SHOW COLUMNS FROM `au_products`");
    $has_rating = false;
    $has_review_count = false;
    if ($product_columns) {
        while ($column = $product_columns->fetch_assoc()) {
            if ($column['Field'] === 'rating') $has_rating = true;
            if ($column['Field'] === 'reviews_count') $has_review_count = true;
        }
    }
    if ($has_rating && $has_review_count) $conn->query("UPDATE `au_products` SET `rating` = NULL, `reviews_count` = 0");

    $stored_settings = $conn->query("SELECT `setting_value` FROM `au_site_settings` WHERE `setting_key` = 'storefront' LIMIT 1");
    if ($stored_settings && ($settings_row = $stored_settings->fetch_assoc())) {
        $settings_value = json_decode($settings_row['setting_value'], true);
        if (is_array($settings_value)) {
            $settings_changed = false;
            if (isset($settings_value['coupons']) && is_array($settings_value['coupons'])) {
                $clean_coupons = array_values(array_filter($settings_value['coupons'], static function ($coupon) {
                    return !in_array(strtoupper((string)($coupon['code'] ?? '')), ['KIGALI2026', 'AUWELCOME'], true);
                }));
                if ($clean_coupons !== $settings_value['coupons']) {
                    $settings_value['coupons'] = $clean_coupons;
                    $settings_changed = true;
                }
            }
            if (($settings_value['campaign']['copy'] ?? '') === 'New arrivals, Kigali showroom restocks, and special deals announced weekly.') {
                $settings_value['campaign']['copy'] = 'Ask the AU Electronics team about current stock and new arrivals.';
                $settings_value['campaign']['ctaText'] = 'Ask about new arrivals';
                $settings_changed = true;
            }
            if ($settings_changed) {
            $settings_json = json_encode($settings_value, JSON_UNESCAPED_SLASHES);
            $save_settings = $conn->prepare("UPDATE `au_site_settings` SET `setting_value` = ? WHERE `setting_key` = 'storefront'");
            $save_settings->bind_param("s", $settings_json);
            $save_settings->execute();
            }
        }
    }

}

function find_active_coupon($code) {
    $code = strtoupper(trim((string)$code));
    if ($code === '') return null;
    foreach ((get_site_settings()['coupons'] ?? []) as $coupon) {
        if (!empty($coupon['active']) && strtoupper(trim((string)($coupon['code'] ?? ''))) === $code) return $coupon;
    }
    return null;
}

function get_site_settings() {
    global $use_mysql, $conn;
    $defaults = default_site_settings();
    if ($use_mysql && $conn) {
        $res = $conn->query("SELECT `setting_value` FROM `au_site_settings` WHERE `setting_key` = 'storefront' LIMIT 1");
        if ($res && ($row = $res->fetch_assoc())) {
            $decoded = json_decode($row['setting_value'], true);
            if (is_array($decoded)) {
                return array_replace_recursive($defaults, $decoded);
            }
        }
    }
    $store = get_json_store();
    if (!empty($store['settings']) && is_array($store['settings'])) {
        return array_replace_recursive($defaults, $store['settings']);
    }
    return $defaults;
}

/**
 * True only when the signed-in account is still an active admin in the database.
 * The role is re-read on every call, so removing someone's admin role or
 * deactivating them takes effect on their very next request.
 */
function is_admin_authenticated() {
    global $use_mysql, $conn;
    $user = $_SESSION['au_user'] ?? null;
    $user_id = is_array($user) ? (int)($user['id'] ?? 0) : 0;
    if ($user_id < 1) {
        unset($_SESSION['au_admin']);
        return false;
    }

    $role = '';
    $status = 'active';
    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("SELECT `role`, `status` FROM `au_users` WHERE `id` = ? LIMIT 1");
        if (!$stmt) return false;
        $stmt->bind_param("i", $user_id);
        if (!$stmt->execute()) return false;
        $row = $stmt->get_result()->fetch_assoc();
        $role = $row['role'] ?? '';
        $status = $row['status'] ?? '';
    } else {
        $store = get_json_store();
        foreach ($store['users'] as $stored_user) {
            if ((int)($stored_user['id'] ?? 0) === $user_id) {
                $role = $stored_user['role'] ?? '';
                $status = $stored_user['status'] ?? 'active';
                break;
            }
        }
    }

    if ($role === 'admin' && $status === 'active') {
        $_SESSION['au_user']['role'] = 'admin';
        return true;
    }
    if (isset($_SESSION['au_user']['role'])) $_SESSION['au_user']['role'] = $role ?: 'customer';
    unset($_SESSION['au_admin']);
    return false;
}
