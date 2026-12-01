
<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Invalid request.');
}

verify_csrf();

$id = (int)($_POST['id'] ?? 0);

// 1. Get the product
$stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($product) {

    // 2. Check whether this product is used in carts or orders
    $stmt = $pdo->prepare("
        SELECT
            (SELECT COUNT(*) FROM cart_items
             WHERE product_id = ?) +
            (SELECT COUNT(*) FROM order_items
             WHERE product_id = ?)
    ");

    $stmt->execute([$id, $id]);

    // 3. Stop deletion if the product is referenced
    if ((int)$stmt->fetchColumn() > 0) {
        exit("Cannot delete this product because it is used in a cart or order.");
    }

    // 4. Delete the product if it is not referenced
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    // 5. Delete its image after successful deletion
    delete_product_image($product['image']);
}

// 6. Return to product management
redirect('product.php');
