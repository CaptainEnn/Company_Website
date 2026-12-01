<?php

require_once '../config/database.php';
require_once '../includes/functions.php';

$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    exit("Invalid cart ID.");
}

$stmt = $pdo->prepare("SELECT * FROM carts WHERE id = ?");
$stmt->execute([$id]);

$cart = $stmt->fetch();

if (!$cart) {
    exit("Cart not found.");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $status = $_POST['status'] ?? '';

    $allowed = [
        'active',
        'abandoned',
        'converted'
    ];

    if (!in_array($status, $allowed, true)) {
        $errors[] = "Invalid cart status.";
    } else {

        $stmt = $pdo->prepare(
            "UPDATE carts SET status = ? WHERE id = ?"
        );

        $stmt->execute([$status, $id]);

        redirect("cart-details.php?id=$id");
    }
}

$stmt = $pdo->prepare(
    "SELECT ci.quantity, p.name, p.price, p.image
     FROM cart_items ci
     LEFT JOIN products p ON ci.product_id = p.id
     WHERE ci.cart_id = ?"
);

$stmt->execute([$id]);

$items = $stmt->fetchAll();

include '../includes/header.php';

?>

<h2 class="text-2xl font-bold mb-6">
    Cart #<?= (int)$cart['id'] ?>
</h2>

<div class="bg-white p-6 rounded-xl shadow mb-6">

    <p><strong>Customer:</strong>
        <?= e($cart['customer_name']) ?>
    </p>

    <p><strong>Email:</strong>
        <?= e($cart['customer_email']) ?>
    </p>

    <p><strong>Created:</strong>
        <?= e($cart['created_at']) ?>
    </p>

    <form method="POST" class="mt-5">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label class="font-medium">Cart Status</label>

        <select name="status" class="border p-3 rounded-lg ml-2">

            <?php foreach (
                ['active','abandoned','converted'] as $status
            ): ?>

                <option
                    value="<?= e($status) ?>"
                    <?= $cart['status'] === $status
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

<?php foreach ($errors as $error): ?>
    <p class="text-red-600 mb-3"><?= e($error) ?></p>
<?php endforeach; ?>

<h3 class="text-xl font-bold mb-4">Cart Items</h3>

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

    <?php
    $total = 0;
    foreach ($items as $item):
        $subtotal = (float)$item['price'] * (int)$item['quantity'];
        $total += $subtotal;
    ?>

        <tr class="border-t">

            <td class="p-4">
                <?= e($item['name'] ?? 'Deleted product') ?>
            </td>

            <td class="p-4">
                $<?= number_format((float)$item['price'], 2) ?>
            </td>

            <td class="p-4">
                <?= (int)$item['quantity'] ?>
            </td>

            <td class="p-4">
                $<?= number_format($subtotal, 2) ?>
            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

</div>

<h3 class="text-xl font-bold mt-6">
    Estimated Total: $<?= number_format($total, 2) ?>
</h3>

<a href="carts.php" class="text-blue-600 inline-block mt-5">
    ← Back to Carts
</a>

<?php include '../includes/footer.php'; ?>
