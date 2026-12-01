<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Escape HTML output
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// CSRF token
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verify_csrf() {
    if (
        $_SERVER['REQUEST_METHOD'] !== 'POST' ||
        !hash_equals(
            $_SESSION['csrf_token'] ?? '',
            $_POST['csrf_token'] ?? ''
        )
    ) {
        http_response_code(403);
        exit("Invalid request.");
    }
}

// Redirect
function redirect($url) {
    header("Location: $url");
    exit;
}

// Pagination
function pagination($pdo, $sql, $params = [], $perPage = 10) {

    $countSql = "SELECT COUNT(*) FROM ($sql) AS records";

    $stmt = $pdo->prepare($countSql);
    $stmt->execute($params);

    $total = (int)$stmt->fetchColumn();

    $pages = max(1, (int)ceil($total / $perPage));

    $current = max(
        1,
        min((int)($_GET['page'] ?? 1), $pages)
    );

    return [
        'total' => $total,
        'pages' => $pages,
        'current' => $current,
        'offset' => ($current - 1) * $perPage,
        'limit' => $perPage
    ];
}

// Upload product image
function upload_product_image($file) {

    if (
        !isset($file) ||
        $file['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Image upload failed.");
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new Exception("Image must be under 2MB.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mime = $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime])) {
        throw new Exception(
            "Only JPG, PNG and WebP images are allowed."
        );
    }

    $directory = __DIR__ . '/../uploads/products/';

    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    $filename = bin2hex(random_bytes(16))
        . '.' . $allowed[$mime];

    $destination = $directory . $filename;

    if (!move_uploaded_file(
        $file['tmp_name'],
        $destination
    )) {
        throw new Exception("Could not save uploaded image.");
    }

    return 'uploads/products/' . $filename;
}

// Delete old uploaded image
function delete_product_image($path) {

    if (!$path) {
        return;
    }

    $prefix = 'uploads/products/';

    if (strpos($path, $prefix) !== 0) {
        return;
    }

    $filename = substr($path, strlen($prefix));

    if (
        basename($filename) !== $filename ||
        !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $filename)
    ) {
        return;
    }

    $fullPath = __DIR__ . '/../' . $path;

    if (is_file($fullPath)) {
        unlink($fullPath);
    }
}
