
<?php
require_once '../includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $keywords = trim($_POST['keywords'] ?? '');
    $productId = trim($_POST['product_id'] ?? '');
    $content = trim($_POST['content'] ?? '');

    $imagePath = null;

    if (
        $title === '' || $category === '' || $author === '' ||
        $description === '' || $content === ''
    ) {
        $error = 'Please fill in all required fields.';
    } elseif ($productId !== '' && !ctype_digit($productId)) {
        $error = 'Product ID must be a valid number.';
    } elseif (
        !isset($_FILES['image']) ||
        $_FILES['image']['error'] !== UPLOAD_ERR_OK
    ) {
        $error = 'Please select an image to upload.';
    } else {
        $uploadDir = __DIR__ . '/../uploads/blog/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileTmp = $_FILES['image']['tmp_name'];

        // Check the actual image type.
        $imageInfo = getimagesize($fileTmp);

        if ($imageInfo === false) {
            $error = 'The uploaded file is not a valid image.';
        } else {
            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif'
            ];

            $mimeType = $imageInfo['mime'];

            if (!isset($allowedTypes[$mimeType])) {
                $error = 'Only JPG, PNG, WEBP and GIF images are allowed.';
            } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
                $error = 'Image size must be less than 5 MB.';
            } else {
                $extension = $allowedTypes[$mimeType];

                $fileName = bin2hex(random_bytes(16)) . '.' . $extension;

                $destination = $uploadDir . $fileName;

                if (!move_uploaded_file($fileTmp, $destination)) {
                    $error = 'Could not upload the image.';
                } else {
                    $imagePath = '../uploads/blog/' . $fileName;

                    try {
                        $stmt = $pdo->prepare("
                            INSERT INTO blog_posts
                            (
                                title, category, author, description,
                                keywords, image, product_id, content
                            )
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                        ");

                        $stmt->execute([
                            $title,
                            $category,
                            $author,
                            $description,
                            $keywords,
                            $imagePath,
                            $productId === '' ? null : (int)$productId,
                            $content
                        ]);

                        header('Location: blog-posts.php');
                        exit;

                    } catch (Exception $e) {
                        // Remove uploaded image if database insert fails.
                        if (file_exists($destination)) {
                            unlink($destination);
                        }

                        $error = 'Could not save the blog post.';
                    }
                }
            }
        }
    }
}
?>

<h2 class="text-2xl font-bold mb-6">Add Blog Post</h2>

<?php if ($error): ?>
    <p class="text-red-600 mb-4">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<form method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded-lg shadow space-y-4">

    <div>
        <label class="block mb-1 font-medium">Title *</label>
        <input type="text" name="title" required
               class="w-full border rounded-lg p-3">
    </div>

    <div>
        <label class="block mb-1 font-medium">Category *</label>
        <select name="category" required
                class="w-full border rounded-lg p-3">
            <option value="">Select category</option>
            <option>Electronics</option>
            <option>Clothing</option>
            <option>Accessories</option>
            <option>Buying Guides</option>
            <option>Reviews</option>
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Author *</label>
        <input type="text" name="author"
               value="ShopZone Editorial Team" required
               class="w-full border rounded-lg p-3">
    </div>

    <div>
        <label class="block mb-1 font-medium">Short Description *</label>
        <textarea name="description" required rows="3"
                  class="w-full border rounded-lg p-3"></textarea>
    </div>

    <div>
        <label class="block mb-1 font-medium">Keywords</label>
        <input type="text" name="keywords"
               class="w-full border rounded-lg p-3">
    </div>

    <div>
        <label class="block mb-1 font-medium">Upload Article Image *</label>
        <input type="file" name="image"
               accept="image/jpeg,image/png,image/webp,image/gif"
               required
               class="w-full border rounded-lg p-3">
        <p class="text-sm text-gray-500 mt-1">
            JPG, PNG, WEBP or GIF. Maximum 5 MB.
        </p>
    </div>

    <div>
        <label class="block mb-1 font-medium">Related Product ID</label>
        <input type="number" name="product_id" min="1"
               placeholder="Optional"
               class="w-full border rounded-lg p-3">
    </div>

    <div>
        <label class="block mb-1 font-medium">Article Content *</label>
        <textarea name="content" required rows="12"
                  class="w-full border rounded-lg p-3"></textarea>
    </div>

    <div class="flex gap-3">
        <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">
            Publish Article
        </button>

        <a href="blog-posts.php"
           class="bg-gray-200 px-5 py-2 rounded-lg">
            Cancel
        </a>
    </div>

</form>

<?php require_once '../includes/footer.php'; ?>
