
<?php

session_start();

require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method not allowed.'
    ]);
    exit;
}

$data = json_decode(
    file_get_contents('php://input'),
    true
);

$itemId = filter_var(
    $data['cart_item_id'] ?? null,
    FILTER_VALIDATE_INT
);

$cartId = $_SESSION['cart_id'] ?? null;

if (!$cartId || !$itemId || $itemId < 1) {

    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid cart item.'
    ]);

    exit;
}

try {

    // Only remove items belonging to this guest's cart
    $stmt = $pdo->prepare(
        "DELETE FROM cart_items
         WHERE id = ? AND cart_id = ?"
    );

    $stmt->execute([
        $itemId,
        $cartId
    ]);

    if ($stmt->rowCount() === 0) {

        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' => 'Cart item not found.'
        ]);

        exit;
    }

    echo json_encode([
        'success' => true,
        'message' => 'Product removed from cart.'
    ]);

} catch (Throwable $error) {

    error_log($error->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to remove product.'
    ]);
}
