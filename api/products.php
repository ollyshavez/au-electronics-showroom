<?php
// AU Electronics - Products API Endpoint
require_once __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];

function product_error($status, $message) {
    http_response_code($status);
    echo json_encode(['status' => 'error', 'message' => $message]);
    exit;
}

/**
 * Cleans and checks the submitted product fields so the admin sees the reason
 * instead of a silent failure. Returns the input with its text fields cleaned.
 */
function check_product_fields($input) {
    foreach (['name', 'category', 'brand', 'specs', 'image'] as $field) {
        if (isset($input[$field]) && is_string($input[$field])) $input[$field] = clean_text($input[$field]);
    }
    if (isset($input['description']) && is_string($input['description'])) $input['description'] = clean_multiline($input['description']);
    // Pictures must be a store file (public/...) or a normal web link; this blocks javascript: and similar links.
    if (!empty($input['image']) && is_string($input['image']) && stripos($input['image'], 'data:') !== 0
        && !preg_match('#^(public/|https?://)#i', $input['image'])) {
        product_error(400, 'The picture must be an uploaded file or a link starting with http:// or https://.');
    }
    $limits = ['name' => 255, 'category' => 64, 'brand' => 64, 'specs' => 2000, 'image' => 2000, 'description' => 10000];
    foreach ($limits as $field => $max) {
        if (!isset($input[$field])) continue;
        if (!is_string($input[$field])) product_error(400, 'The product ' . $field . ' is not valid.');
        if ($field === 'image' && stripos(trim($input[$field]), 'data:') === 0) {
            product_error(400, 'Please use the Upload button for the picture, or paste a normal image link.');
        }
        $length = function_exists('mb_strlen') ? mb_strlen($input[$field], 'UTF-8') : strlen($input[$field]);
        if ($length > $max) product_error(400, 'The product ' . $field . ' is too long (maximum ' . $max . ' characters).');
    }
    foreach (['price', 'stock', 'compare_at_price'] as $field) {
        if (!isset($input[$field])) continue;
        if (!is_numeric($input[$field]) || $input[$field] < 0 || $input[$field] > 2000000000) {
            product_error(400, 'Please enter a valid ' . ($field === 'stock' ? 'stock quantity' : 'price') . '.');
        }
    }
    if (isset($input['price']) && (int)$input['price'] < 1) product_error(400, 'The price must be more than 0 RWF.');
    foreach ((is_array($input['variants'] ?? null) ? $input['variants'] : []) as $variant) {
        if (!is_array($variant) || empty($variant['id']) || !is_numeric($variant['price'] ?? null) || $variant['price'] < 1 || $variant['price'] > 2000000000) {
            product_error(400, 'Please enter a valid price for every color and storage option.');
        }
    }
    return $input;
}

// GET: Retrieve products
if ($method === 'GET') {
    // Filters are cleaned, length-limited and always bound as query parameters.
    $category = au_substr(clean_text($_GET['category'] ?? ''), 0, 64);
    $brand = au_substr(clean_text($_GET['brand'] ?? ''), 0, 64);
    $search = au_substr(clean_text($_GET['search'] ?? ''), 0, 100);
    $min_price = max(0, (int)($_GET['min_price'] ?? 0));
    $max_price = max(0, (int)($_GET['max_price'] ?? 0));
    if ($min_price && $max_price && $min_price > $max_price) [$min_price, $max_price] = [$max_price, $min_price];
    $featured = isset($_GET['featured']) ? (int)$_GET['featured'] : null;

    $results = [];

    if ($use_mysql && $conn) {
        $sql = "SELECT * FROM `au_products` WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($category) && strtolower($category) !== 'all') {
            $sql .= " AND LOWER(`category`) = LOWER(?)";
            $params[] = $category;
            $types .= "s";
        }
        if (!empty($brand) && strtolower($brand) !== 'all') {
            $sql .= " AND LOWER(`brand`) = LOWER(?)";
            $params[] = $brand;
            $types .= "s";
        }
        if (!empty($search)) {
            $sql .= " AND (LOWER(`name`) LIKE ? OR LOWER(`description`) LIKE ? OR LOWER(`specs`) LIKE ?)";
            // Escape LIKE wildcards so "%" or "_" in a search are matched literally.
            $term = '%' . addcslashes(strtolower($search), '%_\\') . '%';
            $params[] = $term; $params[] = $term; $params[] = $term;
            $types .= "sss";
        }
        if ($min_price > 0) {
            $sql .= " AND `price` >= ?";
            $params[] = $min_price;
            $types .= "i";
        }
        if ($max_price > 0) {
            $sql .= " AND `price` <= ?";
            $params[] = $max_price;
            $types .= "i";
        }
        if ($featured !== null) {
            $sql .= " AND `featured` = ?";
            $params[] = $featured;
            $types .= "i";
        }

        $sql .= " ORDER BY `featured` DESC, `id` ASC";

        if (!empty($params)) {
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $res = $stmt->get_result();
        } else {
            $res = $conn->query($sql);
        }

        while ($row = $res->fetch_assoc()) {
            $row['price'] = (int)$row['price'];
            $row['compare_at_price'] = isset($row['compare_at_price']) ? (int)$row['compare_at_price'] : null;
            $row['stock'] = (int)$row['stock'];
            $row['stock_verified'] = (int)($row['stock_verified'] ?? 0);
            $row['featured'] = (int)$row['featured'];
            $row['variants'] = !empty($row['variants_json']) ? (json_decode($row['variants_json'], true) ?: []) : [];
            unset($row['variants_json']);
            unset($row['rating'], $row['reviews_count']);
            $results[] = $row;
        }
    } else {
        // Fallback to JSON store
        $store = get_json_store();
        $products = isset($store['products']) ? $store['products'] : [];

        foreach ($products as $p) {
            $p['stock_verified'] = !empty($p['stock_verified']) ? 1 : 0;
            if (!empty($category) && strtolower($category) !== 'all' && strtolower($p['category']) !== strtolower($category)) {
                continue;
            }
            if (!empty($brand) && strtolower($brand) !== 'all' && strtolower($p['brand']) !== strtolower($brand)) {
                continue;
            }
            if (!empty($search)) {
                $term = strtolower($search);
                if (stripos($p['name'], $term) === false && stripos($p['description'], $term) === false && stripos($p['specs'], $term) === false) {
                    continue;
                }
            }
            if ($min_price > 0 && $p['price'] < $min_price) {
                continue;
            }
            if ($max_price > 0 && $p['price'] > $max_price) {
                continue;
            }
            if ($featured !== null && (int)$p['featured'] !== $featured) {
                continue;
            }
            $results[] = $p;
        }
    }

    echo json_encode([
        'status' => 'success',
        'count' => count($results),
        'products' => $results
    ]);
    exit;
}

// POST: Add new product
if ($method === 'POST') {
    if (!is_admin_authenticated()) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Admin authorization required.']);
        exit;
    }
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || empty($input['name']) || !isset($input['price'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Product name and price are required']);
        exit;
    }

    $input = check_product_fields($input);
    if (trim((string)$input['name']) === '') product_error(400, 'Product name and price are required');

    $id = !empty($input['id']) ? preg_replace('/[^a-z0-9_-]/', '', strtolower($input['id'])) : 'au-' . uniqid();
    $name = trim($input['name']);
    $category = !empty($input['category']) ? trim($input['category']) : 'Accessories';
    $brand = !empty($input['brand']) ? trim($input['brand']) : 'AU Select';
    $specs = !empty($input['specs']) ? trim($input['specs']) : 'AU Standard Specification';
    $price = (int)$input['price'];
    $compare_at_price = !empty($input['compare_at_price']) ? (int)$input['compare_at_price'] : null;
    $stock = isset($input['stock']) ? (int)$input['stock'] : 10;
    $stock_verified = !empty($input['stock_verified']) ? 1 : 0;
    $variants = is_array($input['variants'] ?? null) ? $input['variants'] : [];
    $variants_json = $variants ? json_encode($variants, JSON_UNESCAPED_SLASHES) : null;
    $image = !empty($input['image']) ? trim($input['image']) : 'public/assets/acc-charger.svg';
    $description = !empty($input['description']) ? trim($input['description']) : 'Contact AU Electronics to confirm product details, availability and any applicable warranty.';
    $featured = !empty($input['featured']) ? 1 : 0;

    $new_prod = [
        'id' => $id,
        'name' => $name,
        'category' => $category,
        'brand' => $brand,
        'specs' => $specs,
        'price' => $price,
        'compare_at_price' => $compare_at_price,
        'stock' => $stock,
        'stock_verified' => $stock_verified,
        'variants' => $variants,
        'image' => $image,
        'description' => $description,
        'featured' => $featured
    ];

    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("INSERT INTO `au_products` (`id`, `name`, `category`, `brand`, `specs`, `price`, `compare_at_price`, `stock`, `stock_verified`, `variants_json`, `image`, `description`, `featured`) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssiiiisssi", $id, $name, $category, $brand, $specs, $price, $compare_at_price, $stock, $stock_verified, $variants_json, $image, $description, $featured);
        if (!$stmt->execute()) {
            error_log('AU Electronics: product insert failed: ' . $stmt->error);
            product_error($stmt->errno === 1062 ? 409 : 500, $stmt->errno === 1062 ? 'A product with this ID already exists.' : 'The product could not be saved. Please check the details and try again.');
        }
    }

    // Update JSON
    $store = get_json_store();
    $store['products'][] = $new_prod;
    if (!save_json_store($store) && !$use_mysql) product_error(500, 'The product could not be saved. Please try again.');

    echo json_encode(['status' => 'success', 'product' => $new_prod]);
    exit;
}

// PUT: Update product
if ($method === 'PUT') {
    if (!is_admin_authenticated()) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Admin authorization required.']);
        exit;
    }
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || empty($input['id'])) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Product ID is required']);
        exit;
    }

    $input = check_product_fields($input);
    if (isset($input['name']) && trim($input['name']) === '') product_error(400, 'Product name is required.');

    $id = (string)$input['id'];
    if ($use_mysql && $conn) {
        $find = $conn->prepare("SELECT `id` FROM `au_products` WHERE `id` = ?");
        $find->bind_param("s", $id);
        if (!$find->execute()) product_error(500, 'The product could not be saved. Please try again.');
        if (!$find->get_result()->fetch_assoc()) product_error(404, 'This product no longer exists. Refresh the page and try again.');
    }
    $fields = [];
    $types = "";
    $values = [];

    $allowed = ['name', 'category', 'brand', 'specs', 'price', 'compare_at_price', 'stock', 'stock_verified', 'variants', 'image', 'description', 'featured'];
    foreach ($allowed as $f) {
        if (isset($input[$f])) {
            $column = $f === 'variants' ? 'variants_json' : $f;
            $fields[] = "`$column` = ?";
            if ($f === 'variants') {
                $types .= "s";
                $values[] = json_encode(is_array($input[$f]) ? $input[$f] : [], JSON_UNESCAPED_SLASHES);
            } elseif (in_array($f, ['price', 'compare_at_price', 'stock', 'stock_verified', 'featured'])) {
                $types .= "i";
                $values[] = $f === 'compare_at_price' && $input[$f] === null ? null : (int)$input[$f];
            } else {
                $types .= "s";
                $values[] = $input[$f];
            }
        }
    }

    if (!empty($fields) && $use_mysql && $conn) {
        $sql = "UPDATE `au_products` SET " . implode(", ", $fields) . " WHERE `id` = ?";
        $types .= "s";
        $values[] = $id;
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$values);
        if (!$stmt->execute()) {
            error_log('AU Electronics: product update failed: ' . $stmt->error);
            product_error(500, 'The changes could not be saved. Please check the details and try again.');
        }
    }

    // Update JSON
    $store = get_json_store();
    foreach ($store['products'] as &$p) {
        if ($p['id'] === $id) {
            foreach ($allowed as $f) {
                if (isset($input[$f])) {
                    if ($f === 'variants') {
                        $p[$f] = is_array($input[$f]) ? $input[$f] : [];
                    } elseif (in_array($f, ['price', 'compare_at_price', 'stock', 'stock_verified', 'featured'])) {
                        $p[$f] = (int)$input[$f];
                    } else {
                        $p[$f] = $input[$f];
                    }
                }
            }
            break;
        }
    }
    unset($p);
    if (!save_json_store($store) && !$use_mysql) product_error(500, 'The changes could not be saved. Please try again.');

    echo json_encode(['status' => 'success', 'message' => 'Product updated successfully']);
    exit;
}

// DELETE: Remove product
if ($method === 'DELETE') {
    if (!is_admin_authenticated()) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Admin authorization required.']);
        exit;
    }
    $id = isset($_GET['id']) ? trim($_GET['id']) : '';
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Product ID is required']);
        exit;
    }

    if ($use_mysql && $conn) {
        $stmt = $conn->prepare("DELETE FROM `au_products` WHERE `id` = ?");
        $stmt->bind_param("s", $id);
        if (!$stmt->execute()) {
            error_log('AU Electronics: product delete failed: ' . $stmt->error);
            product_error(500, 'The product could not be deleted. Please try again.');
        }
        if ($stmt->affected_rows < 1) product_error(404, 'This product no longer exists. Refresh the page.');
    }

    $store = get_json_store();
    $store['products'] = array_values(array_filter($store['products'], function($p) use ($id) {
        return $p['id'] !== $id;
    }));
    if (!save_json_store($store) && !$use_mysql) product_error(500, 'The product could not be deleted. Please try again.');

    echo json_encode(['status' => 'success', 'message' => 'Product deleted successfully']);
    exit;
}
