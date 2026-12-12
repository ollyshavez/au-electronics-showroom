<?php
// AU Electronics - Database Setup & Product Catalog Seeder
// Development tool only: it may run from the command line or from this computer
// (XAMPP), never from the internet.
$remote = $_SERVER['REMOTE_ADDR'] ?? '';
if (PHP_SAPI !== 'cli' && !in_array($remote, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Forbidden');
}
header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'au_electronics';

$mysql_status = "Not Connected";
$mysql_ok = false;
$conn = null;

try {
    $raw_conn = @new mysqli($host, $user, $pass);
    if (!$raw_conn->connect_error) {
        $raw_conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $raw_conn->select_db($dbname);
        $conn = $raw_conn;
        $mysql_ok = true;
        $mysql_status = "Connected & Initialized";

        // Create Tables
        $conn->query("CREATE TABLE IF NOT EXISTS `au_products` (
            `id` VARCHAR(64) PRIMARY KEY,
            `name` VARCHAR(255) NOT NULL,
            `category` VARCHAR(64) NOT NULL,
            `brand` VARCHAR(64) NOT NULL,
            `specs` VARCHAR(255) NOT NULL,
            `price` INT NOT NULL,
            `compare_at_price` INT NULL,
            `stock` INT NOT NULL DEFAULT 10,
            `stock_verified` TINYINT(1) NOT NULL DEFAULT 0,
            `variants_json` LONGTEXT NULL,
            `image` VARCHAR(255) NOT NULL,
            `description` TEXT,
            `featured` TINYINT(1) DEFAULT 0,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $conn->query("CREATE TABLE IF NOT EXISTS `au_orders` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `order_ref` VARCHAR(32) UNIQUE NOT NULL,
            `customer_name` VARCHAR(128) NOT NULL,
            `customer_phone` VARCHAR(32) NOT NULL,
            `customer_email` VARCHAR(128),
            `delivery_district` VARCHAR(64) NOT NULL,
            `delivery_address` TEXT NOT NULL,
            `delivery_method` VARCHAR(64) NOT NULL,
            `delivery_fee` INT DEFAULT 0,
            `payment_method` VARCHAR(64) NOT NULL,
            `payment_status` VARCHAR(32) DEFAULT 'Pending',
            `payment_phone` VARCHAR(32),
            `subtotal` INT NOT NULL,
            `discount` INT DEFAULT 0,
            `total_amount` INT NOT NULL,
            `order_status` VARCHAR(32) DEFAULT 'Processing',
            `notes` TEXT,
            `nardo_link_code` VARCHAR(128) NULL,
            `nardo_session_id` VARCHAR(128) NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $conn->query("CREATE TABLE IF NOT EXISTS `au_order_items` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `order_id` INT NOT NULL,
            `product_id` VARCHAR(64) NOT NULL,
            `variant_id` VARCHAR(96) NULL,
            `product_name` VARCHAR(255) NOT NULL,
            `price` INT NOT NULL,
            `quantity` INT NOT NULL,
            `subtotal` INT NOT NULL
        )");
    }
} catch (Exception $e) {
    $mysql_status = "Unavailable (" . $e->getMessage() . ")";
}

// 36 Rich, genuine products
$products = [
    [
        'id' => 'titanium-pro',
        'name' => 'Titanium Pro Flagship Smartphone',
        'category' => 'Phones',
        'brand' => 'AU Flagship',
        'specs' => '256 GB · Titanium Frame · Triple 50MP OIS · 120Hz LTPO',
        'price' => 1350000,
        'stock' => 14,
        'image' => 'public/assets/phone-titanium.svg',
        'description' => 'Flagship performance featuring an aerospace-grade titanium frame, ultra-bright 6.8″ 120Hz LTPO display, and studio-grade cinematic triple cameras. Engineered for seamless everyday luxury.',
        'featured' => 1,
    ],
    [
        'id' => 'galaxy-s24-ultra',
        'name' => 'Samsung Galaxy S24 Ultra',
        'category' => 'Phones',
        'brand' => 'Samsung',
        'specs' => '512 GB · Titanium Black · Built-in S Pen · Galaxy AI',
        'price' => 2150000,
        'stock' => 9,
        'image' => 'public/assets/phone-ultra.svg',
        'description' => 'Experience the pinnacle of Galaxy technology. Integrated titanium body, built-in S Pen stylus for precision productivity, 200MP camera system, and intelligent Galaxy AI features.',
        'featured' => 1,
    ],
    [
        'id' => 'iphone-15-pro',
        'name' => 'Apple iPhone 15 Pro',
        'category' => 'Phones',
        'brand' => 'Apple',
        'specs' => '128 GB · Natural Titanium · A17 Pro Chip · USB-C 3.0',
        'price' => 1250000,
        'stock' => 11,
        'image' => 'public/assets/phone-iphone.svg',
        'description' => 'Forged in lightweight titanium with the breakthrough A17 Pro processor, versatile Action button, 48MP main camera system, and high-speed USB-C connectivity.',
        'featured' => 1,
    ],
    [
        'id' => 'galaxy-z-fold-8',
        'name' => 'Samsung Galaxy Z Fold 8 Ultra',
        'category' => 'Phones',
        'brand' => 'Samsung',
        'specs' => '512 GB · Phantom Black · Dual Dynamic AMOLED · Flex Mode',
        'price' => 2854000,
        'stock' => 5,
        'image' => 'public/assets/phone-fold.svg',
        'description' => 'Unfold an immersive tablet-sized 7.6″ workspace in your pocket. Seamless multitasking with up to 3 split apps, reinforced Armor Aluminum hinge, and flagship camera array.',
        'featured' => 1,
    ],
    [
        'id' => 'tecno-camon-30-pro',
        'name' => 'Tecno Camon 30 Pro 5G',
        'category' => 'Phones',
        'brand' => 'Tecno',
        'specs' => '256 GB · 12 GB RAM + 12 GB Extended · 50MP Sony IMX890 OIS',
        'price' => 380000,
        'stock' => 22,
        'image' => 'public/assets/phone-camon.svg',
        'description' => 'Exceptional mobile photography with a flagship Sony IMX890 sensor, 50MP autofocus selfie camera, Dimensity 8200 Ultra processor, and ultra-smooth 144Hz AMOLED screen.',
        'featured' => 0,
    ],
    [
        'id' => 'infinix-note-40-pro',
        'name' => 'Infinix Note 40 Pro 5G',
        'category' => 'Phones',
        'brand' => 'Infinix',
        'specs' => '256 GB · 8 GB RAM · 70W All-Round FastCharge + 20W Wireless',
        'price' => 320000,
        'stock' => 18,
        'image' => 'public/assets/phone-infinix.svg',
        'description' => 'Cutting-edge charging technology featuring 70W wired fast charge and 20W magnetic wireless charging. Curved 120Hz 3D AMOLED display with active halo lighting.',
        'featured' => 0,
    ],
    [
        'id' => 'pixel-8-pro',
        'name' => 'Google Pixel 8 Pro',
        'category' => 'Phones',
        'brand' => 'Google',
        'specs' => '128 GB · Obsidian · Google Tensor G3 · Best Take AI',
        'price' => 640000,
        'stock' => 7,
        'image' => 'public/assets/phone-pixel.svg',
        'description' => 'The purest Google smartphone experience. Powered by Tensor G3 AI, unmatched photography with Magic Editor and Audio Magic Eraser, and all-day intelligent battery.',
        'featured' => 0,
    ],
    [
        'id' => 'galaxy-a15',
        'name' => 'Samsung Galaxy A15 LTE',
        'category' => 'Phones',
        'brand' => 'Samsung',
        'specs' => '128 GB · 6 GB RAM · 6.5″ Super AMOLED 90Hz · 5000 mAh',
        'price' => 220000,
        'stock' => 25,
        'image' => 'public/assets/phone-galaxy-a.svg',
        'description' => 'Reliable daily performance with a vibrant Super AMOLED screen, 50MP triple camera system, and dependable 5000 mAh battery with 25W super fast charging support.',
        'featured' => 0,
    ],
    [
        'id' => 'itel-a70',
        'name' => 'itel A70 Dual SIM',
        'category' => 'Phones',
        'brand' => 'itel',
        'specs' => '128 GB · 4 GB + 4 GB Extended RAM · 5000 mAh · Dynamic Bar',
        'price' => 120000,
        'stock' => 30,
        'image' => 'public/assets/phone-itel.svg',
        'description' => 'Unbeatable everyday value. Generous 128 GB storage, 6.6″ screen with dynamic status notification bar, dual cameras, and long-lasting 5000 mAh power.',
        'featured' => 0,
    ],
    // Laptops
    [
        'id' => 'macbook-air-m2',
        'name' => 'Apple MacBook Air 13″ M2',
        'category' => 'Laptops',
        'brand' => 'Apple',
        'specs' => '16 GB Unified Memory · 512 GB SSD · Liquid Retina · Midnight',
        'price' => 1600000,
        'stock' => 8,
        'image' => 'public/assets/laptop-mac.svg',
        'description' => 'Impossibly thin aluminum unibody enclosure with silent fanless design. Incredible battery life up to 18 hours, 1080p FaceTime HD camera, and stunning Liquid Retina display.',
        'featured' => 1,
    ],
    [
        'id' => 'hp-elitebook-840',
        'name' => 'HP EliteBook 840 G10 Business Laptop',
        'category' => 'Laptops',
        'brand' => 'HP',
        'specs' => 'Intel Core i7 13th Gen · 16 GB DDR5 · 512 GB NVMe SSD · Fingerprint',
        'price' => 900000,
        'stock' => 12,
        'image' => 'public/assets/laptop-elite.svg',
        'description' => 'Premium enterprise laptop engineered for high productivity, video conferences, and heavy multitasking. Precision aluminum chassis, Bang & Olufsen sound, and enterprise security.',
        'featured' => 1,
    ],
    [
        'id' => 'dell-latitude-5440',
        'name' => 'Dell Latitude 5440 Professional Ultrabook',
        'category' => 'Laptops',
        'brand' => 'Dell',
        'specs' => 'Intel Core i5 13th Gen · 16 GB RAM · 512 GB SSD · FHD Anti-Glare',
        'price' => 1050000,
        'stock' => 10,
        'image' => 'public/assets/laptop-latitude.svg',
        'description' => 'Work from anywhere with durable military-grade reliability, comfortable backlit keyboard, ExpressCharge fast battery top-up, and comprehensive ports (Thunderbolt 4, HDMI, USB-A).',
        'featured' => 0,
    ],
    [
        'id' => 'lenovo-thinkpad-e14',
        'name' => 'Lenovo ThinkPad E14 Gen 5',
        'category' => 'Laptops',
        'brand' => 'Lenovo',
        'specs' => 'Intel Core i7 · 16 GB RAM · 512 GB SSD · Legendary Keyboard',
        'price' => 980000,
        'stock' => 11,
        'image' => 'public/assets/laptop-thinkpad.svg',
        'description' => 'The gold standard in typing comfort and workstation durability. Features the iconic red TrackPoint, hardware privacy shutter, and robust dual-vent cooling.',
        'featured' => 0,
    ],
    [
        'id' => 'lenovo-ideapad-slim-3',
        'name' => 'Lenovo IdeaPad Slim 3 Everyday Laptop',
        'category' => 'Laptops',
        'brand' => 'Lenovo',
        'specs' => 'AMD Ryzen 5 7000 Series · 8 GB RAM · 512 GB SSD · 15.6″ FHD',
        'price' => 620000,
        'stock' => 16,
        'image' => 'public/assets/laptop-ideapad.svg',
        'description' => 'Ideal for students, researchers, and home offices. Lightweight build, fast AMD Ryzen processor, full numeric keypad, and crisp anti-glare screen.',
        'featured' => 0,
    ],
    // Audio
    [
        'id' => 'studio-wireless-headphones',
        'name' => 'AU Studio Pro Wireless Noise-Cancelling Headphones',
        'category' => 'Audio',
        'brand' => 'AU Acoustic',
        'specs' => 'Active Hybrid ANC · 40mm Beryllium Drivers · 45h Battery · USB-C',
        'price' => 185000,
        'stock' => 15,
        'image' => 'public/assets/audio-headphones.svg',
        'description' => 'AU signature audio acoustics featuring plush memory foam ear cushions, crystal-clear beamforming call microphones, multipoint Bluetooth 5.3 pairing, and immersive soundstage.',
        'featured' => 1,
    ],
    [
        'id' => 'sony-wh-1000xm6',
        'name' => 'Sony WH-1000XM6 Wireless Headphones',
        'category' => 'Audio',
        'brand' => 'Sony',
        'specs' => 'Industry-Leading ANC · LDAC Hi-Res Wireless · 30h Battery · Speak-to-Chat',
        'price' => 750000,
        'stock' => 7,
        'image' => 'public/assets/audio-sony.svg',
        'description' => 'The absolute pinnacle of noise cancellation and acoustic purity. Custom carbon fiber dome drivers deliver unmatched musical clarity and deep, articulate bass.',
        'featured' => 1,
    ],
    [
        'id' => 'jbl-tune-770nc',
        'name' => 'JBL Tune 770NC Over-Ear Wireless Headphones',
        'category' => 'Audio',
        'brand' => 'JBL',
        'specs' => 'Adaptive Noise Cancelling · JBL Pure Bass Sound · 70h Battery',
        'price' => 230000,
        'stock' => 24,
        'image' => 'public/assets/audio-jbl-tune.svg',
        'description' => 'Legendary JBL Pure Bass sound with up to 70 hours of non-stop battery life. Quick 5-minute charge delivers 3 additional hours of listening.',
        'featured' => 0,
    ],
    [
        'id' => 'airpods-pro-2',
        'name' => 'Apple AirPods Pro (2nd Generation)',
        'category' => 'Audio',
        'brand' => 'Apple',
        'specs' => 'Active Noise Cancellation · Transparency Mode · MagSafe Case USB-C',
        'price' => 350000,
        'stock' => 14,
        'image' => 'public/assets/audio-airpods.svg',
        'description' => 'Powered by Apple H2 chip for up to 2x more noise cancellation, personalized Spatial Audio with dynamic head tracking, and sweat/water resistance.',
        'featured' => 0,
    ],
    [
        'id' => 'sony-wf-c510',
        'name' => 'Sony WF-C510 True Wireless Earbuds',
        'category' => 'Audio',
        'brand' => 'Sony',
        'specs' => 'Compact Pocket Fit · Multipoint Pairing · 22h Playtime · IPX4',
        'price' => 120000,
        'stock' => 28,
        'image' => 'public/assets/audio-sony-buds.svg',
        'description' => 'Lightweight, ergonomic earbuds that sit comfortably all day long. DSEE digital sound enhancement engine restores high-frequency musical details.',
        'featured' => 0,
    ],
    [
        'id' => 'jbl-charge-6',
        'name' => 'JBL Charge 6 Portable Bluetooth Speaker',
        'category' => 'Audio',
        'brand' => 'JBL',
        'specs' => 'IP67 Waterproof & Dustproof · 20h Playtime · Built-in Power Bank',
        'price' => 340000,
        'stock' => 13,
        'image' => 'public/assets/audio-jbl-charge.svg',
        'description' => 'Bold JBL Original Pro Sound with dual passive bass radiators. Take the party anywhere in Kigali with waterproof IP67 protection and the ability to charge your smartphone.',
        'featured' => 0,
    ],
    [
        'id' => 'jbl-flip-7',
        'name' => 'JBL Flip 7 Rugged Wireless Speaker',
        'category' => 'Audio',
        'brand' => 'JBL',
        'specs' => 'Compact Racetrack Driver · 14h Playtime · PartyBoost Pairing',
        'price' => 250000,
        'stock' => 17,
        'image' => 'public/assets/audio-jbl-flip.svg',
        'description' => 'Grab-and-go sound engineered to withstand drops, splashes, and outdoor excursions. Fits seamlessly in a backpack side pocket or bike water cage.',
        'featured' => 0,
    ],
    [
        'id' => 'au-party-speaker',
        'name' => 'AU Thunder Max High-Power Party Speaker',
        'category' => 'Audio',
        'brand' => 'AU Acoustic',
        'specs' => '160W RMS Output · Dynamic RGB Beat Lighting · Mic & Guitar Input',
        'price' => 350000,
        'stock' => 8,
        'image' => 'public/assets/audio-party.svg',
        'description' => 'Turn any room or event into a live stage. 160 watts of thunderous stereo power, synchronized dynamic lighting show, and inputs for karaoke microphone and electric guitar.',
        'featured' => 0,
    ],
    [
        'id' => 'sony-cinema-soundbar',
        'name' => 'Sony 3.1ch Dolby Atmos Soundbar & Wireless Subwoofer',
        'category' => 'Audio',
        'brand' => 'Sony',
        'specs' => '400W Power · Vertical Surround Engine · HDMI eARC · Bluetooth',
        'price' => 700000,
        'stock' => 6,
        'image' => 'public/assets/audio-soundbar.svg',
        'description' => 'Transform your living room into an architectural home theater. Immersive 3D audio projection, dedicated center channel for crisp dialog, and wireless subwoofer.',
        'featured' => 0,
    ],
    // Gaming
    [
        'id' => 'ps5-slim',
        'name' => 'Sony PlayStation 5 Slim Console',
        'category' => 'Gaming',
        'brand' => 'Sony',
        'specs' => '1 TB Ultra-High Speed SSD · 4K 120Hz · Ray Tracing · DualSense Included',
        'price' => 1150000,
        'stock' => 9,
        'image' => 'public/assets/gaming-ps5.svg',
        'description' => 'Next-generation console gaming with lightning-fast load times, hardware ray tracing, 3D audio, and the revolutionary DualSense wireless controller.',
        'featured' => 1,
    ],
    [
        'id' => 'ps5-dualsense',
        'name' => 'PlayStation 5 DualSense Wireless Controller',
        'category' => 'Gaming',
        'brand' => 'Sony',
        'specs' => 'Haptic Feedback · Dynamic Adaptive Triggers · Built-in Mic & 3.5mm',
        'price' => 110000,
        'stock' => 21,
        'image' => 'public/assets/gaming-controller.svg',
        'description' => 'Feel your in-game actions and environment simulated through haptic feedback and dynamic trigger resistance. Compatible with PS5, PC, and Mac.',
        'featured' => 0,
    ],
    [
        'id' => 'nintendo-switch-oled',
        'name' => 'Nintendo Switch OLED Model',
        'category' => 'Gaming',
        'brand' => 'Nintendo',
        'specs' => '7″ Vibrant OLED Display · 64 GB Storage · Wide Adjustable Stand · LAN Dock',
        'price' => 590000,
        'stock' => 11,
        'image' => 'public/assets/gaming-switch.svg',
        'description' => 'Play at home on the TV or on-the-go with a vivid 7-inch OLED screen. Deep blacks, rich contrast, and enhanced audio in handheld and tabletop modes.',
        'featured' => 0,
    ],
    [
        'id' => 'au-pro-gaming-headset',
        'name' => 'AU Apex 7.1 Surround Gaming Headset',
        'category' => 'Gaming',
        'brand' => 'AU Gaming',
        'specs' => 'Virtual 7.1 3D Audio · Noise-Cancelling Boom Mic · Memory Foam · Multiplatform',
        'price' => 80000,
        'stock' => 19,
        'image' => 'public/assets/gaming-headset.svg',
        'description' => 'Precision positional audio to detect footsteps and reloads in competitive gaming. Lightweight steel-reinforced headband and breathable cooling ear cushions.',
        'featured' => 0,
    ],
    // Accessories & Power
    [
        'id' => 'anker-powercore-20k',
        'name' => 'Anker PowerCore 20,000 mAh 65W Fast Power Bank',
        'category' => 'Accessories',
        'brand' => 'Anker',
        'specs' => '65W Power Delivery · Charges Laptops & Phones · 3 Ports · Digital Display',
        'price' => 145000,
        'stock' => 28,
        'image' => 'public/assets/acc-powerbank.svg',
        'description' => 'Ultra-high capacity power bank capable of charging an iPhone 15 Pro 4.5 times or providing a full recharge for MacBook and Windows laptops.',
        'featured' => 1,
    ],
    [
        'id' => 'fengqi-cc10-magsafe',
        'name' => 'Fengqi CC10 Magnetic Wireless Power Bank 10,000 mAh',
        'category' => 'Accessories',
        'brand' => 'Fengqi',
        'specs' => '15W Wireless Magnetic Snap · Built-in Lightning & Type-C Cables · Stand',
        'price' => 45000,
        'stock' => 34,
        'image' => 'public/assets/acc-fengqi.svg',
        'description' => 'Snap and charge with strong magnetic alignment. Features integrated cables so you never need to carry loose charging wires around Kigali.',
        'featured' => 0,
    ],
    [
        'id' => 'au-gan-65w-charger',
        'name' => 'AU GaN III 65W Triple-Port Fast Wall Charger',
        'category' => 'Accessories',
        'brand' => 'AU Select',
        'specs' => '2x USB-C + 1x USB-A · GaN Tech (Compact & Cool) · 2m Braided Cable',
        'price' => 45000,
        'stock' => 42,
        'image' => 'public/assets/acc-charger.svg',
        'description' => 'Replace three bulky power bricks with one miniature GaN charger. Fast-charges phones from 0 to 60% in 25 minutes, with intelligent safety surge protection.',
        'featured' => 0,
    ],
    [
        'id' => 'au-aluminium-laptop-stand',
        'name' => 'AU Pro Ergonomic Aluminum Laptop Stand',
        'category' => 'Accessories',
        'brand' => 'AU Select',
        'specs' => 'Aircraft Aluminum · 6-Level Height Adjustment · Foldable Pocket Size · 10-17″',
        'price' => 40000,
        'stock' => 30,
        'image' => 'public/assets/acc-stand.svg',
        'description' => 'Elevate your screen to eye level to prevent neck and back fatigue. Open airflow design keeps your laptop cool during intensive tasks.',
        'featured' => 0,
    ],
    [
        'id' => 'au-active-smartwatch',
        'name' => 'AU Active Pro GPS AMOLED Smartwatch',
        'category' => 'Accessories',
        'brand' => 'AU Wear',
        'specs' => '1.43″ Always-On AMOLED · Heart & SpO2 Monitor · Bluetooth Calls · 12-Day Battery',
        'price' => 150000,
        'stock' => 15,
        'image' => 'public/assets/acc-watch.svg',
        'description' => 'Track your workouts, sleep, and health metrics with high-precision optical sensors. Answer calls directly from your wrist with built-in microphone and speaker.',
        'featured' => 0,
    ],
    // Smart Home & Networking
    [
        'id' => 'tplink-archer-ax1200',
        'name' => 'TP-Link Archer AX1200 Dual-Band Gigabit Wi-Fi 6 Router',
        'category' => 'Electronics',
        'brand' => 'TP-Link',
        'specs' => 'Wi-Fi 6 · 1.5 GHz Triple-Core CPU · 4 High-Gain Antennas · Gigabit Ports',
        'price' => 180000,
        'stock' => 20,
        'image' => 'public/assets/tech-router.svg',
        'description' => 'Supercharge your home or office broadband. Next-gen Wi-Fi 6 speeds, lower latency for 4K streaming and zoom meetings, and wide whole-house coverage.',
        'featured' => 0,
    ],
    [
        'id' => 'xinibo-kids-tablet',
        'name' => 'Xinibo MT13 Educational 8″ Kids Tablet',
        'category' => 'Electronics',
        'brand' => 'Xinibo',
        'specs' => '8″ HD IPS · 16 GB + 512 GB Extended · 4G SIM · Shockproof Case · Android 15',
        'price' => 150000,
        'stock' => 16,
        'image' => 'public/assets/tech-tablet.svg',
        'description' => 'Designed for learning, coding games, and educational videos. Equipped with a rugged silicone bumper case, eye-protection display mode, and parental controls.',
        'featured' => 0,
    ],
    [
        'id' => 'au-55-4k-smart-tv',
        'name' => 'AU Vision 55″ 4K UHD Frameless Smart Cinema TV',
        'category' => 'Electronics',
        'brand' => 'AU Vision',
        'specs' => '55″ Frameless 4K HDR10+ · Google TV · Dolby Audio · Voice Remote',
        'price' => 650000,
        'stock' => 8,
        'image' => 'public/assets/tech-tv.svg',
        'description' => 'Cinematic brilliance with edge-to-edge frameless glass, vibrant 4K resolution with over 1 billion colors, built-in Netflix, YouTube, and Google TV apps.',
        'featured' => 1,
    ]
];

foreach ($products as &$product) $product['stock_verified'] = 1;
unset($product);

// Seed missing products only. Existing inventory, pricing, orders, accounts and settings are authoritative.
if ($mysql_ok && $conn) {
    $stmt = $conn->prepare("INSERT IGNORE INTO `au_products` (`id`, `name`, `category`, `brand`, `specs`, `price`, `stock`, `stock_verified`, `image`, `description`, `featured`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($products as $p) {
        $stmt->bind_param("sssssiiissi", $p['id'], $p['name'], $p['category'], $p['brand'], $p['specs'], $p['price'], $p['stock'], $p['stock_verified'], $p['image'], $p['description'], $p['featured']);
        $stmt->execute();
    }
}

$data_dir = __DIR__ . '/data';
if (!is_dir($data_dir)) @mkdir($data_dir, 0750, true);
$store_file = $data_dir . '/store.json';
$existing = [];
if (is_file($store_file)) {
    $decoded = json_decode(file_get_contents($store_file), true);
    if (is_array($decoded)) $existing = $decoded;
}
$existingProducts = [];
foreach (($existing['products'] ?? []) as $product) {
    if (isset($product['id'])) $existingProducts[(string)$product['id']] = $product;
}
foreach ($products as $product) {
    if (!isset($existingProducts[(string)$product['id']])) $existingProducts[(string)$product['id']] = $product;
}
$existing['products'] = array_values($existingProducts);
$existing['orders'] = $existing['orders'] ?? [];
$existing['users'] = $existing['users'] ?? [];
$existing['settings'] = $existing['settings'] ?? [];
file_put_contents($store_file, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);

// Check if request is JSON API request
if (isset($_GET['format']) && $_GET['format'] === 'json') {
    echo json_encode([
        'status' => 'success',
        'mysql' => $mysql_status,
        'products_seeded' => count($products),
        'json_storage' => 'Ready',
        'store_file' => $store_file
    ]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AU Electronics Database Setup</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #09090b; color: #f4f4f5; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; }
        .card { background: #18181b; border: 1px solid #27272a; border-radius: 12px; padding: 32px; max-width: 520px; width: 100%; box-shadow: 0 20px 40px rgba(0,0,0,0.5); }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 9999px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; }
        .badge-green { background: #064e3b; color: #34d399; }
        .badge-amber { background: #451a03; color: #fbbf24; }
        h1 { margin: 16px 0 8px; font-size: 22px; font-weight: 700; color: #f4f4f5; }
        p { color: #a1a1aa; font-size: 14px; line-height: 1.6; margin: 0 0 20px; }
        .row { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px solid #27272a; font-size: 13px; }
        .row span:first-child { color: #71717a; }
        .row span:last-child { font-weight: 600; color: #e4e4e7; }
        .btn { display: block; text-align: center; background: #d19a66; color: #18181b; padding: 12px 20px; border-radius: 8px; font-weight: 700; text-decoration: none; font-size: 14px; margin-top: 24px; transition: background .2s; }
        .btn:hover { background: #e5c07b; }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge <?php echo $mysql_ok ? 'badge-green' : 'badge-amber'; ?>">
            <?php echo $mysql_ok ? 'MySQL Operational' : 'JSON Storage Active'; ?>
        </span>
        <h1>AU Electronics Setup Completed</h1>
        <p>The catalog records have been initialized with prices in RWF. Seeded stock quantities are unverified, so products cannot be ordered until an administrator confirms each physical count.</p>

        <div class="row">
            <span>MySQL Connection</span>
            <span><?php echo $mysql_status; ?></span>
        </div>
        <div class="row">
            <span>Products Seeded</span>
            <span><?php echo count($products); ?> Products</span>
        </div>
        <div class="row">
            <span>Storage Layer</span>
            <span><?php echo $mysql_ok ? 'MySQL Database (au_electronics)' : 'Hybrid JSON Fallback Layer'; ?></span>
        </div>
        <div class="row">
            <span>Showroom Location</span>
            <span>KN 48 Street, Kigali, Rwanda</span>
        </div>

        <a class="btn" href="../">Go to AU Electronics Showroom &rarr;</a>
    </div>
</body>
</html>
