<?php

require_once '../config/database.php';
require_once '../includes/functions.php';

$search = trim($_GET['search'] ?? '');

$sql = "SELECT c.*,
        COUNT(ci.id) AS item_count
        FROM carts c
        LEFT JOIN cart_items ci ON c.id = ci.cart_id
        WHERE c.customer_name LIKE :search
        OR c.customer_email LIKE :search
        GROUP BY c.id";

$pageInfo = pagination(
    $pdo,
    $sql,
    ['search' => "%$search%"],
    10
);

$stmt = $pdo->prepare(
    $sql . " ORDER BY c.id DESC LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(':search', "%$search%");
$stmt->bindValue(':limit', $pageInfo['limit'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pageInfo['offset'], PDO::PARAM_INT);

$stmt->execute();

$carts = $stmt->fetchAll();

include '../includes/header.php';

?>

<h2 class="text-2xl font-bold mb-6">
    Shopping Cart Management
</h2>

<form method="GET" class="mb-6 flex gap-3">

    <input
        name="search"
        value="<?= e($search) ?>"
        placeholder="Search customer..."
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
            <th class="p-4">Cart ID</th>
            <th class="p-4">Customer</th>
            <th class="p-4">Email</th>
            <th class="p-4">Items</th>
            <th class="p-4">Status</th>
            <th class="p-4">Actions</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($carts as $cart): ?>

        <tr class="border-t">

            <td class="p-4">
                #<?= (int)$cart['id'] ?>
            </td>

            <td class="p-4">
                <?= e($cart['customer_name']) ?>
            </td>

            <td class="p-4">
                <?= e($cart['customer_email']) ?>
            </td>

            <td class="p-4">
                <?= (int)$cart['item_count'] ?>
            </td>

            <td class="p-4">
                <?= e(ucfirst($cart['status'])) ?>
            </td>

            <td class="p-4">
                <a
                    href="cart-details.php?id=<?= (int)$cart['id'] ?>"
                    class="text-blue-600"
                >
                    View Details
                </a>
            </td>

        </tr>

    <?php endforeach; ?>

    <?php if (!$carts): ?>
        <tr>
            <td colspan="6" class="p-6 text-center">
                No shopping carts found.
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
