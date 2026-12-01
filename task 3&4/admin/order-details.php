<?php

require_once '../config/database.php';
require_once '../includes/functions.php';

$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    exit("Invalid order ID.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM orders WHERE id = ?"
);

$stmt->execute([$id]);

$order = $stmt->fetch();

if (!$order) {
    exit("Order not found.");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $status = $_POST['status'] ?? '';

    $allowed = [
        'pending',
        'processing',
        'shipped',
        'completed',
        'cancelled'
    ];

    if (!in_array($status, $allowed, true)) {

        $errors[] = "Invalid order status.";

    } else {

        $stmt = $pdo->prepare(
            "UPDATE orders SET status = ? WHERE id = ?"
        );

        $stmt->execute([$status, $id]);

        redirect("order-details.php?id=$id");
    }
}

// Get order items
$stmt = $pdo->prepare(
    "SELECT * FROM order_items WHERE order_id = ?"
);

$stmt->execute([$id]);

$items = $stmt->fetchAll();

include '../includes/header.php';

?>

<h2 class="text-2xl font-bold mb-6">
    Order #<?= (int)$order['id'] ?>
</h2>

<div class="bg-white p-6 rounded-xl shadow mb-6">

    <h3 class="text-xl font-bold mb-4">
        Customer Information
    </h3>

    <p class="mb-2">
        <strong>Name:</strong>
        <?= e($order['customer_name']) ?>
    </p>

    <p class="mb-2">
        <strong>Email:</strong>
        <?= e($order['customer_email']) ?>
    </p>

    <p class="mb-2">
        <strong>Address:</strong>
        <?= nl2br(e($order['customer_address'])) ?>
    </p>

    <p class="mb-2">
        <strong>Order Date:</strong>
        <?= e($order['created_at']) ?>
    </p>

</div>

<div class="bg-white p-6 rounded-xl shadow mb-6">

    <h3 class="text-xl font-bold mb-4">
        Update Order Status
    </h3>

    <?php foreach ($errors as $error): ?>

        <p class="text-red-600 mb-3">
            <?= e($error) ?>
        </p>

    <?php endforeach; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <select
            name="status"
            class="border p-3 rounded-lg"
            required
        >

            <?php
            $statuses = [
                'pending',
                'processing',
                'shipped',
                'completed',
                'cancelled'
            ];

            foreach ($statuses as $status):
            ?>

                <option
                    value="<?= e($status) ?>"
                    <?= $order['status'] === $status
                        ? 'selected' : '' ?>
                >
                    <?= e(ucfirst($status)) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button class="bg-blue-600 text-white px-5 py-3 rounded-lg ml-2">
            Update Status
        </button>

    </form>

</div>

<h3 class="text-xl font-bold mb-4">
    Purchased Products
</h3>

<div class="bg-white rounded-xl shadow overflow-x-auto">

<table class="w-full text-left">

    <thead class="bg-gray-100">
        <tr>
            <th class="p-4">Product</th>
            <th class="p-4">Price</th>
            <th class="p-4">Quantity</th>
            <th class="p-4">Subtotal</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($items as $item): ?>

        <tr class="border-t">

            <td class="p-4">
                <?= e($item['product_name']) ?>
            </td>

            <td class="p-4">
                $<?= number_format($item['price'], 2) ?>
            </td>

            <td class="p-4">
                <?= (int)$item['quantity'] ?>
            </td>

            <td class="p-4">
                $<?= number_format(
                    $item['price'] * $item['quantity'],
                    2
                ) ?>
            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

</div>

<h3 class="text-2xl font-bold mt-6">
    Total: $<?= number_format($order['total_amount'], 2) ?>
</h3>

<a href="orders.php" class="text-blue-600 inline-block mt-5">
    ← Back to Orders
</a>

<?php include '../includes/footer.php'; ?>
