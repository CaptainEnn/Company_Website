
<?php
require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $stmt = $pdo->query(
        "SELECT id, name, category, description, price, stock, image
         FROM products
         ORDER BY id DESC"
    );

    $products = $stmt->fetchAll();

    echo json_encode($products);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to retrieve products.'
    ]);
}
