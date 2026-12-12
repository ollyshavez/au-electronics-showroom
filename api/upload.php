<?php
// AU Electronics - Image Upload & Media Library API
require_once __DIR__ . '/db.php';

$method = $_SERVER['REQUEST_METHOD'];
$assets_dir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'assets';
$upload_dir = $assets_dir . DIRECTORY_SEPARATOR . 'uploads';

if (!file_exists($upload_dir)) {
    @mkdir($upload_dir, 0777, true);
}

// GET: List available images in public/assets and public/assets/uploads
if ($method === 'GET') {
    $images = [];
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

    if (is_dir($upload_dir)) {
        foreach (scandir($upload_dir) as $f) {
            if ($f === '.' || $f === '..') continue;
            $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed_ext)) {
                $images[] = [
                    'name' => $f,
                    'path' => 'public/assets/uploads/' . $f,
                    'group' => 'Uploaded'
                ];
            }
        }
    }

    if (is_dir($assets_dir)) {
        foreach (scandir($assets_dir) as $f) {
            if ($f === '.' || $f === '..' || $f === 'uploads') continue;
            $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed_ext)) {
                $images[] = [
                    'name' => $f,
                    'path' => 'public/assets/' . $f,
                    'group' => 'Store Assets'
                ];
            }
        }
    }

    echo json_encode([
        'status' => 'success',
        'images' => $images
    ]);
    exit;
}

// POST: Upload a new image file
if ($method === 'POST') {
    if (!is_admin_authenticated()) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'message' => 'Admin authorization required to upload images.']);
        exit;
    }

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'No image file received or upload error.']);
        exit;
    }

    $file = $_FILES['image'];
    if ($file['size'] > 8 * 1024 * 1024) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Image file size must be 8 MB or less.']);
        exit;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $mime_by_ext = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
    $image_info = @getimagesize($file['tmp_name']);
    if (!isset($mime_by_ext[$ext]) || !$image_info || ($image_info['mime'] ?? '') !== $mime_by_ext[$ext]) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Unsupported or invalid image. Use PNG, JPG, WEBP, or GIF.']);
        exit;
    }

    $base_name = preg_replace('/[^a-z0-9_-]/i', '-', pathinfo($file['name'], PATHINFO_FILENAME));
    $base_name = trim($base_name, '-') ?: 'au-media';
    $filename = strtolower($base_name) . '-' . bin2hex(random_bytes(6)) . '.' . $ext;
    $dest = $upload_dir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Failed to save uploaded image on server.']);
        exit;
    }

    $rel_path = 'public/assets/uploads/' . $filename;
    echo json_encode([
        'status' => 'success',
        'path' => $rel_path,
        'filename' => $filename
    ]);
    exit;
}
