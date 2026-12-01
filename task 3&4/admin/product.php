<?php

require_once '../config/database.php';
require_once '../includes/functions.php';

// Search
$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM products
        WHERE name LIKE :search1
        OR category LIKE :search2";

$params = [
    'search1' => "%$search%",
    'search2' => "%$search%"
];

// Pagination
$pageInfo = pagination(
    $pdo,
    $sql,
    $params,
    10
);

// Fetch products
$stmt = $pdo->prepare(
    $sql . " ORDER BY id DESC LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(':search1', "%$search%");
$stmt->bindValue(':search2', "%$search%");
$stmt->bindValue(':limit', $pageInfo['limit'], PDO::PARAM_INT);
$stmt->bindValue(':offset', $pageInfo['offset'], PDO::PARAM_INT);

$stmt->execute();

$products = $stmt->fetchAll();

include '../includes/header.php';

?>

<div class="flex justify-between items-center mb-6">

    <h2 class="text-2xl font-bold">Products</h2>

    <a href="product-form.php"
       class="bg-blue-600 text-white px-5 py-3 rounded-lg">
        + Add Product
    </a>

</div>

<form method="GET" class="mb-6 flex gap-3">

    <input
        type="text"
        name="search"
        value="<?= e($search) ?>"
        placeholder="Search products..."
        class="border p-3 rounded-lg flex-1"
    >

    <button class="bg-gray-800 text-white px-5 rounded-lg">
        Search
    </button>

</form>

<div class="bg-white rounded-xl shadow overflow-x-auto">

<table class="w-full text-left">

    <thead class="bg-gray-100">
        <tr>
            <th class="p-4">Image</th>
            <th class="p-4">Name</th>
            <th class="p-4">Category</th>
            <th class="p-4">Price</th>
            <th class="p-4">Stock</th>
            <th class="p-4">Actions</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($products as $product): ?>

        <tr class="border-t">

            <td class="p-4">
                <?php if ($product['image']): ?>
                    <img
                        src="../<?= e($product['image']) ?>"
                        class="w-16 h-16 object-cover rounded"
                        alt="Product"
                    >
                <?php else: ?>
                    No image
                <?php endif; ?>
            </td>

            <td class="p-4">
                <?= e($product['name']) ?>
            </td>

            <td class="p-4">
                <?= e($product['category']) ?>
            </td>

            <td class="p-4">
                $<?= number_format($product['price'], 2) ?>
            </td>

            <td class="p-4">
                <?= (int)$product['stock'] ?>
            </td>

            <td class="p-4 whitespace-nowrap">

                <a
                    href="product-form.php?id=<?= (int)$product['id'] ?>"
                    class="text-blue-600 mr-3"
                >
                    Edit
                </a>

                <form
                    action="product-delete.php"
                    method="POST"
                    class="inline"
                    onsubmit="return confirm('Delete this product?')"
                >

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= e(csrf_token()) ?>">

                    <input type="hidden"
                           name="id"
                           value="<?= (int)$product['id'] ?>">

                    <button class="text-red-600">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

    <?php endforeach; ?>

    <?php if (!$products): ?>
        <tr>
            <td colspan="6" class="p-6 text-center">
                No products found.
            </td>
        </tr>
    <?php endif; ?>

    </tbody>

</table>

</div>

<!-- Pagination -->

<div class="flex gap-2 mt-6">

    <?php for ($i = 1; $i <= $pageInfo['pages']; $i++): ?>

        <a
            href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
            class="px-4 py-2 rounded border
            <?= $i === $pageInfo['current']
                ? 'bg-blue-600 text-white'
                : 'bg-white' ?>"
        >
            <?= $i ?>
        </a>

    <?php endfor; ?>

</div>

<?php include '../includes/footer.php'; ?>
