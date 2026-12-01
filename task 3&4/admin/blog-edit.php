
<?php
require_once '../includes/header.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    echo '<p>Invalid article ID.</p>';
    require_once '../includes/footer.php';
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    echo '<p>Article not found.</p>';
    require_once '../includes/footer.php';
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $keywords = trim($_POST['keywords'] ?? '');
    $productId = trim($_POST['product_id'] ?? '');
    $content = trim($_POST['content'] ?? '');

    $newImagePath = $post['image'];

    if (
        $title === '' || $category === '' || $author === '' ||
        $description === '' || $content === ''
    ) {
        $error = 'Please fill in all required fields.';
    } elseif ($productId !== '' && !ctype_digit($productId)) {
        $error = 'Product ID must be a valid number.';
    } else {
        $upload = $_FILES['image'] ?? null;
        $newImageFile = null;

        if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($upload['error'] !== UPLOAD_ERR_OK) {
                $error = 'Image upload failed.';
            } else {
                $imageInfo = getimagesize($upload['tmp_name']);

                $allowedTypes = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    'image/gif' => 'gif'
                ];

                if ($imageInfo === false) {
                    $error = 'The uploaded file is not a valid image.';
                } elseif (!isset($allowedTypes[$imageInfo['mime']])) {
                    $error = 'Only JPG, PNG, WEBP and GIF images are allowed.';
                } elseif ($upload['size'] > 5 * 1024 * 1024) {
                    $error = 'Image size must be less than 5 MB.';
                } else {
                    $uploadDir = __DIR__ . '/../uploads/blog/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $extension = $allowedTypes[$imageInfo['mime']];
                    $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
                    $destination = $uploadDir . $fileName;

                    if (move_uploaded_file($upload['tmp_name'], $destination)) {
                        $newImageFile = $destination;
                        $newImagePath = '../uploads/blog/' . $fileName;
                    } else {
                        $error = 'Could not upload the new image.';
                    }
                }
            }
        }

        if ($error === '') {
            try {
                $stmt = $pdo->prepare("
                    UPDATE blog_posts
                    SET title = ?,
                        category = ?,
                        author = ?,
                        description = ?,
                        keywords = ?,
                        image = ?,
                        product_id = ?,
                        content = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $title,
                    $category,
                    $author,
                    $description,
                    $keywords,
                    $newImagePath,
                    $productId === '' ? null : (int)$productId,
                    $content,
                    $id
                ]);

                // Delete the previous uploaded image only after successful update.
                if ($newImageFile && $post['image']) {
                    $oldImage = realpath(__DIR__ . '/' . $post['image']);
                    $blogUploadDir = realpath(__DIR__ . '/../uploads/blog');

                    if (
                        $oldImage &&
                        $blogUploadDir &&
                        strpos($oldImage, $blogUploadDir . DIRECTORY_SEPARATOR) === 0 &&
                        is_file($oldImage)
                    ) {
                        unlink($oldImage);
                    }
                }

                header('Location: blog-posts.php');
                exit;

            } catch (Exception $e) {
                if ($newImageFile && file_exists($newImageFile)) {
                    unlink($newImageFile);
                }

                $error = 'Could not update the blog post.';
            }
        }
    }

    $post = array_merge($post, [
        'title' => $title,
        'category' => $category,
        'author' => $author,
        'description' => $description,
        'keywords' => $keywords,
        'product_id' => $productId,
        'content' => $content,
        'image' => $newImagePath
    ]);
}
?>

<h2 class="text-2xl font-bold mb-6">Edit Blog Post</h2>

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
               value="<?= htmlspecialchars($post['title']) ?>"
               class="w-full border rounded-lg p-3">
    </div>

    <div>
        <label class="block mb-1 font-medium">Category *</label>
        <select name="category" required
                class="w-full border rounded-lg p-3">
            <?php
            $categories = [
                'Electronics', 'Clothing', 'Accessories',
                'Buying Guides', 'Reviews'
            ];

            foreach ($categories as $category):
            ?>
                <option value="<?= htmlspecialchars($category) ?>"
                    <?= $post['category'] === $category ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label class="block mb-1 font-medium">Author *</label>
        <input type="text" name="author" required
               value="<?= htmlspecialchars($post['author']) ?>"
               class="w-full border rounded-lg p-3">
    </div>

    <div>
        <label class="block mb-1 font-medium">Short Description *</label>
        <textarea name="description" required rows="3"
                  class="w-full border rounded-lg p-3"><?= htmlspecialchars($post['description']) ?></textarea>
    </div>

    <div>
        <label class="block mb-1 font-medium">Keywords</label>
        <input type="text" name="keywords"
               value="<?= htmlspecialchars($post['keywords'] ?? '') ?>"
               class="w-full border rounded-lg p-3">
    </div>

    <div>
        <label class="block mb-1 font-medium">Current Image</label>

        <?php if ($post['image']): ?>
            <img src="<?= htmlspecialchars($post['image']) ?>"
                 alt="Current article image"
                 style="max-width: 200px; margin-bottom: 10px;">
        <?php else: ?>
            <p>No image uploaded.</p>
        <?php endif; ?>

        <label class="block mb-1 font-medium">Choose a Replacement Image</label>
        <input type="file" name="image"
               accept="image/jpeg,image/png,image/webp,image/gif"
               class="w-full border rounded-lg p-3">

        <p class="text-sm text-gray-500 mt-1">
            Leave empty to keep the current image. Maximum 5 MB.
        </p>
    </div>

    <div>
        <label class="block mb-1 font-medium">Related Product ID</label>
        <input type="number" name="product_id" min="1"
               value="<?= htmlspecialchars((string)($post['product_id'] ?? '')) ?>"
               class="w-full border rounded-lg p-3">
    </div>

    <div>
        <label class="block mb-1 font-medium">Article Content *</label>
        <textarea name="content" required rows="12"
                  class="w-full border rounded-lg p-3"><?= htmlspecialchars($post['content']) ?></textarea>
    </div>

    <div class="flex gap-3">
        <button type="submit"
                class="bg-blue-600 text-white px-5 py-2 rounded-lg">
            Save Changes
        </button>

        <a href="blog-posts.php"
           class="bg-gray-200 px-5 py-2 rounded-lg">
            Cancel
        </a>
    </div>

</form>

<?php require_once '../includes/footer.php'; ?>
