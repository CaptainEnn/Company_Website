<?php

require_once '../config/database.php';
require_once '../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

$product = [
    'name' => '',
    'category' => '',
    'description' => '',
    'price' => '',
    'stock' => '',
    'image' => null
];

if ($id > 0) {

    $stmt = $pdo->prepare(
        "SELECT * FROM products WHERE id = ?"
    );

    $stmt->execute([$id]);

    $product = $stmt->fetch();

    if (!$product) {
        exit("Product not found.");
    }
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verify_csrf();

    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';

    // Validation
    if ($name === '' || strlen($name) > 150) {
        $errors[] = "Name is required (maximum 150 characters).";
    }

    if ($category === '' || strlen($category) > 100) {
        $errors[] = "Valid category is required.";
    }

    if (strlen($description) > 5000) {
        $errors[] = "Description is too long.";
    }

    if (
        !is_numeric($price) ||
        !is_finite((float)$price) ||
        (float)$price <= 0 ||
        (float)$price > 99999999.99
    ) {
        $errors[] = "Enter a valid price.";
    }

    if (
        filter_var($stock, FILTER_VALIDATE_INT) === false ||
        (int)$stock < 0
    ) {
        $errors[] = "Stock must be a non-negative integer.";
    }

    $newImage = null;

    // Upload image
    if (!$errors) {
        try {
            $newImage = upload_product_image(
                $_FILES['image'] ?? null
            );
        } catch (Exception $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {

        if ($id > 0) {

            $image = $newImage ?? $product['image'];

            $stmt = $pdo->prepare(
                "UPDATE products SET
                    name = ?,
                    category = ?,
                    description = ?,
                    price = ?,
                    stock = ?,
                    image = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $name,
                $category,
                $description,
                $price,
                $stock,
                $image,
                $id
            ]);

            if ($newImage) {
                delete_product_image($product['image']);
            }

        } else {

            $stmt = $pdo->prepare(
                "INSERT INTO products
                (name, category, description, price, stock, image)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $category,
                $description,
                $price,
                $stock,
                $newImage
            ]);

        }

        redirect('product.php');
    }
}

include '../includes/header.php';

?>

<h2 class="text-2xl font-bold mb-6">
    <?= $id ? 'Edit Product' : 'Add Product' ?>
</h2>

<?php foreach ($errors as $error): ?>

    <div class="bg-red-100 text-red-700 p-3 mb-3 rounded">
        <?= e($error) ?>
    </div>

<?php endforeach; ?>

<form method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-xl shadow space-y-5">

    <input type="hidden"
           name="csrf_token"
           value="<?= e(csrf_token()) ?>">

    <div>
        <label class="block mb-2 font-medium">
            Product Name
        </label>

        <input
            type="text"
            name="name"
            maxlength="150"
            required
            value="<?= e($_POST['name'] ?? $product['name']) ?>"
            class="border p-3 w-full rounded-lg"
        >
    </div>

    <div>
        <label class="block mb-2 font-medium">
            Category
        </label>

        <input
            type="text"
            name="category"
            maxlength="100"
            required
            value="<?= e($_POST['category'] ?? $product['category']) ?>"
            class="border p-3 w-full rounded-lg"
        >
    </div>

    <div>
        <label class="block mb-2 font-medium">
            Description
        </label>

        <textarea
            name="description"
            maxlength="5000"
            class="border p-3 w-full rounded-lg"
        ><?= e($_POST['description'] ?? $product['description']) ?></textarea>
    </div>

    <div>
        <label class="block mb-2 font-medium">
            Price
        </label>

        <input
            type="number"
            name="price"
            min="0.01"
            max="99999999.99"
            step="0.01"
            required
            value="<?= e($_POST['price'] ?? $product['price']) ?>"
            class="border p-3 w-full rounded-lg"
        >
    </div>

    <div>
        <label class="block mb-2 font-medium">
            Stock Quantity
        </label>

        <input
            type="number"
            name="stock"
            min="0"
            step="1"
            required
            value="<?= e($_POST['stock'] ?? $product['stock']) ?>"
            class="border p-3 w-full rounded-lg"
        >
    </div>

    <div>
        <label class="block mb-2 font-medium">
            Product Image (JPG, PNG, WebP; max 2MB)
        </label>

        <input
            type="file"
            name="image"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="border p-3 w-full rounded-lg"
        >

        <?php if ($product['image']): ?>
            <img
                src="../<?= e($product['image']) ?>"
                class="w-24 mt-3 rounded"
                alt="Current product"
            >
        <?php endif; ?>
    </div>

    <button class="bg-blue-600 text-white px-6 py-3 rounded-lg">
        Save Product
    </button>

    <a href="product.php" class="ml-3 text-gray-600">
        Cancel
    </a>

</form>

<?php include '../includes/footer.php'; ?>
