<?php

require_once '../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Count products
$totalProducts = $pdo->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

// Count orders
$totalOrders = $pdo->query(
    "SELECT COUNT(*) FROM orders"
)->fetchColumn();

// Count active carts
$activeCarts = $pdo->query(
    "SELECT COUNT(*) FROM carts WHERE status = 'active'"
)->fetchColumn();

// Total completed sales
$totalSales = $pdo->query(
    "SELECT COALESCE(SUM(total_amount), 0)
     FROM orders
     WHERE status = 'completed'"
)->fetchColumn();

// Recent orders
$recentOrders = $pdo->query(
    "SELECT * FROM orders
     ORDER BY id DESC LIMIT 5"
)->fetchAll();

include '../includes/header.php';

?>

<h2 class="text-2xl font-bold mb-6">
    Dashboard Overview
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">

    <div class="bg-white p-6 rounded-xl shadow">
        <p class="text-gray-500">Total Products</p>
        <h3 class="text-3xl font-bold mt-3">
            <?= (int)$totalProducts ?>
        </h3>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <p class="text-gray-500">Total Orders</p>
        <h3 class="text-3xl font-bold mt-3">
            <?= (int)$totalOrders ?>
        </h3>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <p class="text-gray-500">Active Carts</p>
        <h3 class="text-3xl font-bold mt-3">
            <?= (int)$activeCarts ?>
        </h3>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <p class="text-gray-500">Completed Sales</p>
        <h3 class="text-3xl font-bold mt-3">
            $<?= number_format($totalSales, 2) ?>
        </h3>
    </div>

</div>

<h3 class="text-xl font-bold mt-10 mb-5">
    Recent Orders
</h3>

<div class="bg-white rounded-xl shadow overflow-x-auto">

<table class="w-full text-left">

    <thead class="bg-gray-100">
        <tr>
            <th class="p-4">Order ID</th>
            <th class="p-4">Customer</th>
            <th class="p-4">Total</th>
            <th class="p-4">Status</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($recentOrders as $order): ?>

        <tr class="border-t">

            <td class="p-4">
                #<?= (int)$order['id'] ?>
            </td>

            <td class="p-4">
                <?= e($order['customer_name']) ?>
            </td>

            <td class="p-4">
                $<?= number_format($order['total_amount'], 2) ?>
            </td>

            <td class="p-4">
                <?= e(ucfirst($order['status'])) ?>
            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>

</table>

</div>

<?php include '../includes/footer.php'; ?>
