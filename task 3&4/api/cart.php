
<?php

session_start();

require_once '../config/database.php';

header('Content-Type: application/json; charset=utf-8');

function response($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

try {

    // GET: Retrieve the current cart count
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        if (!isset($_SESSION['cart_id'])) {
            response([
                'success' => true,
                'item_count' => 0
            ]);
        }

        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(quantity), 0)
             FROM cart_items
             WHERE cart_id = ?"
        );

        $stmt->execute([$_SESSION['cart_id']]);

        response([
            'success' => true,
            'item_count' => (int)$stmt->fetchColumn()
        ]);
    }

    // POST: Add a product to the cart
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $data = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($data)) {
            response([
                'success' => false,
                'message' => 'Invalid request data.'
            ], 400);
        }

        $productId = filter_var(
            $data['product_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $quantity = filter_var(
            $data['quantity'] ?? 1,
            FILTER_VALIDATE_INT
        );

        if (!$productId || $productId < 1 ||
            !$quantity || $quantity < 1) {

            response([
                'success' => false,
                'message' => 'Invalid product or quantity.'
            ], 400);
        }

        $pdo->beginTransaction();

        // Check whether the product exists
        $stmt = $pdo->prepare(
            "SELECT id, name, stock
             FROM products
             WHERE id = ?
             FOR UPDATE"
        );

        $stmt->execute([$productId]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            $pdo->rollBack();

            response([
                'success' => false,
                'message' => 'Product not found.'
            ], 404);
        }

        // Check stock
        if ((int)$product['stock'] < 1) {
            $pdo->rollBack();

            response([
                'success' => false,
                'message' => 'This product is out of stock.'
            ], 400);
        }

        // Check whether the guest already has a cart
        $cartId = $_SESSION['cart_id'] ?? null;

        if ($cartId) {

            $stmt = $pdo->prepare(
                "SELECT id FROM carts WHERE id = ?"
            );

            $stmt->execute([$cartId]);

            if (!$stmt->fetch()) {
                unset($_SESSION['cart_id']);
                $cartId = null;
            }
        }

        // First-time guest: request customer information
        if (!$cartId) {

            $customerName = trim(
                $data['customer_name'] ?? ''
            );

            $customerEmail = trim(
                $data['customer_email'] ?? ''
            );

            if (
                $customerName === '' ||
                !filter_var(
                    $customerEmail,
                    FILTER_VALIDATE_EMAIL
                )
            ) {
                $pdo->rollBack();

                response([
                    'success' => false,
                    'needs_customer' => true,
                    'message' => 'Please provide your name and email.'
                ], 409);
            }

            // Create a new guest cart
            $stmt = $pdo->prepare(
                "INSERT INTO carts
                 (customer_name, customer_email, status)
                 VALUES (?, ?, 'active')"
            );

            $stmt->execute([
                $customerName,
                $customerEmail
            ]);

            $cartId = (int)$pdo->lastInsertId();

            $_SESSION['cart_id'] = $cartId;
        }

        // Check existing quantity
        $stmt = $pdo->prepare(
            "SELECT id, quantity
             FROM cart_items
             WHERE cart_id = ? AND product_id = ?"
        );

        $stmt->execute([
            $cartId,
            $productId
        ]);

        $existingItem = $stmt->fetch(PDO::FETCH_ASSOC);

        $currentQuantity = $existingItem
            ? (int)$existingItem['quantity']
            : 0;

        $newQuantity = $currentQuantity + $quantity;

        // Prevent adding more than available stock
        if ($newQuantity > (int)$product['stock']) {

            $pdo->rollBack();

            response([
                'success' => false,
                'message' => 'Not enough stock available. Maximum available: '
                    . $product['stock']
            ], 400);
        }

        // Update quantity if product already exists
        if ($existingItem) {

            $stmt = $pdo->prepare(
                "UPDATE cart_items
                 SET quantity = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $newQuantity,
                $existingItem['id']
            ]);

        } else {

            // Otherwise insert a new cart item
            $stmt = $pdo->prepare(
                "INSERT INTO cart_items
                 (cart_id, product_id, quantity)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $cartId,
                $productId,
                $quantity
            ]);
        }

        // Calculate total cart quantity
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(quantity), 0)
             FROM cart_items
             WHERE cart_id = ?"
        );

        $stmt->execute([$cartId]);

        $itemCount = (int)$stmt->fetchColumn();

        $pdo->commit();

        response([
            'success' => true,
            'message' => $product['name'] . ' added to cart!',
            'cart_id' => $cartId,
            'item_count' => $itemCount
        ]);
    }

    response([
        'success' => false,
        'message' => 'Method not allowed.'
    ], 405);

} catch (Throwable $error) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($error->getMessage());

    response([
        'success' => false,
        'message' => 'A server error occurred.'
    ], 500);
}
