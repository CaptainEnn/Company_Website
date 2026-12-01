<?php

require_once '../config/database.php';
require_once '../includes/functions.php';

$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM orders
        WHERE customer_name LIKE :search
        OR customer_email LIKE :search";

$pageInfo = pagination(
    $pdo,
    $sql,
    ['search' => "%$search%"],
    10
);

$stmt = $pdo->prepare(
    $sql . " ORDER BY id DESC LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(':search', "%$search%");
$stmt->bindValue(':limit', $pageInfo['limit'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pageInfo['offset'], PDO::PARAM_INT);

$stmt->execute();

$orders = $stmt->fetchAll();

include '../includes/header.php';

?>

<h2 class="text-2xl font-bold mb-6">
    Order Management
</h2>

<form method="GET" class="mb-6 flex gap-3">

    <input
        name="search"
        value="<?= e($search) ?>"
        placeholder="Search customer or email..."
        class="border p-3 rounded-lg flex-1"
    >

    <button class="bg-blue-600 text-white px-5 rounded-lg">
        Search
    </button>

</form>

<div class="bg-white rounded-xl shadow overflow-x-auto">

<table class="w-full text-left">

    <thead class="bg-gray-100">
        <tr>
            <th class="p-4">Order ID</th>
            <th class="p-4">Customer</th>
            <th class="p-4">Email</th>
            <th class="p-4">Total</th>
            <th class="p-4">Status</th>
            <th class="p-4">Date</th>
            <th class="p-4">Actions</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($orders as $order): ?>

        <tr class="border-t">

            <td class="p-4">
                #<?= (int)$order['id'] ?>
            </td>

            <td class="p-4">
                <?= e($order['customer_name']) ?>
            </td>

            <td class="p-4">
                <?= e($order['customer_email']) ?>
            </td>

            <td class="p-4">
                $<?= number_format($order['total_amount'], 2) ?>
            </td>

            <td class="p-4">
                <?= e(ucfirst($order['status'])) ?>
            </td>

            <td class="p-4">
                <?= e($order['created_at']) ?>
            </td>

            <td class="p-4">
                <a
                    href="order-details.php?id=<?= (int)$order['id'] ?>"
                    class="text-blue-600"
                >
                    View Details
                </a>
            </td>

        </tr>

    <?php endforeach; ?>

    <?php if (!$orders): ?>
        <tr>
            <td colspan="7" class="p-6 text-center">
                No orders found.
            </td>
        </tr>
    <?php endif; ?>

    </tbody>

</table>

</div>

<div class="flex gap-2 mt-6">

    <?php for ($i = 1; $i <= $pageInfo['pages']; $i++): ?>

        <a
            href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
            class="border px-4 py-2 rounded
            <?= $i === $pageInfo['current']
                ? 'bg-blue-600 text-white'
                : 'bg-white' ?>"
        >
            <?= $i ?>
        </a>

    <?php endfor; ?>

</div>

<?php include '../includes/footer.php'; ?>
