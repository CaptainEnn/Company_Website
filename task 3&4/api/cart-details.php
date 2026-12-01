
<?php

session_start();

require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

try {

    if (!isset($_SESSION['cart_id'])) {
        echo json_encode([
            'success' => true,
            'items' => [],
            'total' => 0,
            'item_count' => 0
        ]);
        exit;
    }

    $cartId = (int)$_SESSION['cart_id'];

    $stmt = $pdo->prepare(
        "SELECT
            ci.id AS cart_item_id,
            ci.product_id,
            ci.quantity,
            p.name,
            p.description,
            p.price,
            p.image,
            p.stock
         FROM cart_items ci
         INNER JOIN products p
            ON ci.product_id = p.id
         WHERE ci.cart_id = ?
         ORDER BY ci.id DESC"
    );

    $stmt->execute([$cartId]);

    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $total = 0;
    $itemCount = 0;

    foreach ($items as &$item) {

        $item['price'] = (float)$item['price'];
        $item['quantity'] = (int)$item['quantity'];
        $item['subtotal'] =
            $item['price'] * $item['quantity'];

        $total += $item['subtotal'];
        $itemCount += $item['quantity'];
    }

    unset($item);

    echo json_encode([
        'success' => true,
        'items' => $items,
        'total' => $total,
        'item_count' => $itemCount
    ]);

} catch (Throwable $error) {

    error_log($error->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to load shopping cart.'
    ]);
}
