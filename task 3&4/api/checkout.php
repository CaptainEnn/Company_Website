
<?php
session_start();

require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

function respond($success, $message, $extra = []) {
    echo json_encode(array_merge([
        'success' => $success,
        'message' => $message
    ], $extra));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    respond(false, 'Method not allowed.');
}

$input = json_decode(file_get_contents('php://input'), true);

$name = trim($input['customer_name'] ?? '');
$email = trim($input['customer_email'] ?? '');
$address = trim($input['customer_address'] ?? '');

if ($name === '' || $email === '' || $address === '') {
    http_response_code(400);
    respond(false, 'Please fill in all checkout fields.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    respond(false, 'Please enter a valid email address.');
}

if (empty($_SESSION['cart_id'])) {
    http_response_code(400);
    respond(false, 'Your shopping cart is empty.');
}

$cartId = $_SESSION['cart_id'];

try {
    $pdo->beginTransaction();

    // Lock the cart items and products during checkout.
    $stmt = $pdo->prepare("
        SELECT
            ci.product_id,
            ci.quantity,
            p.name,
            p.price,
            p.stock
        FROM cart_items ci
        INNER JOIN products p ON ci.product_id = p.id
        WHERE ci.cart_id = ?
        FOR UPDATE
    ");

    $stmt->execute([$cartId]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($items)) {
        $pdo->rollBack();
        http_response_code(400);
        respond(false, 'Your shopping cart is empty.');
    }

    $total = 0;

    // Check stock and calculate the order total.
    foreach ($items as $item) {
        if ((int)$item['quantity'] > (int)$item['stock']) {
            $pdo->rollBack();
            http_response_code(400);
            respond(
                false,
                'Not enough stock for ' . $item['name'] . '. Please update your cart.'
            );
        }

        $total += (float)$item['price'] * (int)$item['quantity'];
    }

    // Create the order.
    $stmt = $pdo->prepare("
        INSERT INTO orders (
            customer_name,
            customer_email,
            customer_address,
            total_amount,
            status
        )
        VALUES (?, ?, ?, ?, 'pending')
    ");

    $stmt->execute([$name, $email, $address, $total]);

    $orderId = $pdo->lastInsertId();

    // Save each product in order_items and update stock.
    $insertItem = $pdo->prepare("
        INSERT INTO order_items (
            order_id,
            product_id,
            product_name,
            price,
            quantity
        )
        VALUES (?, ?, ?, ?, ?)
    ");

    $updateStock = $pdo->prepare("
        UPDATE products
        SET stock = stock - ?
        WHERE id = ?
    ");

    foreach ($items as $item) {
        $insertItem->execute([
            $orderId,
            $item['product_id'],
            $item['name'],
            $item['price'],
            $item['quantity']
        ]);

        $updateStock->execute([
            $item['quantity'],
            $item['product_id']
        ]);
    }

    // Mark the cart as converted.
    $stmt = $pdo->prepare("
        UPDATE carts
        SET status = 'converted'
        WHERE id = ?
    ");

    $stmt->execute([$cartId]);

    // Finish the transaction.
    $pdo->commit();

    unset($_SESSION['cart_id']);

    respond(true, 'Your order has been placed successfully.', [
        'order_id' => $orderId
    ]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(500);
    respond(false, 'Checkout failed. Please try again.');
}
