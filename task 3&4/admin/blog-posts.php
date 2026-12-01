
<?php
require_once '../includes/header.php';

$stmt = $pdo->query("
    SELECT id, title, category, author, created_at
    FROM blog_posts
    ORDER BY created_at DESC
");

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">Blog Posts</h2>
        <p class="text-gray-500">Manage your ShopZone articles.</p>
    </div>

    <a href="blog-create.php"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg">
        + Add New Post
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-4">Title</th>
                <th class="p-4">Category</th>
                <th class="p-4">Author</th>
                <th class="p-4">Created</th>
                <th class="p-4">Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php if (empty($posts)): ?>
            <tr>
                <td colspan="5" class="p-4 text-center text-gray-500">
                    No blog posts yet.
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <tr class="border-t">
                    <td class="p-4 font-medium">
                        <?= htmlspecialchars($post['title']) ?>
                    </td>

                    <td class="p-4">
                        <?= htmlspecialchars($post['category']) ?>
                    </td>

                    <td class="p-4">
                        <?= htmlspecialchars($post['author']) ?>
                    </td>

                    <td class="p-4">
                        <?= htmlspecialchars($post['created_at']) ?>
                    </td>

                    <td class="p-4 whitespace-nowrap">
                        <a href="blog-edit.php?id=<?= (int)$post['id'] ?>"
                           class="text-blue-600 hover:underline mr-3">
                            Edit
                        </a>

                        <form action="blog-delete.php"
                              method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Delete this article?');">

                            <input type="hidden"
                                   name="id"
                                   value="<?= (int)$post['id'] ?>">

                            <button type="submit"
                                    class="text-red-600 hover:underline">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php'; ?>
