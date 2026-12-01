<?php
require_once '../config/database.php';

// Delete a comment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = filter_var($_POST['delete_id'], FILTER_VALIDATE_INT);

    if ($deleteId) {
        $stmt = $pdo->prepare("DELETE FROM blog_comments WHERE id = ?");
        $stmt->execute([$deleteId]);
    }

    header('Location: blog-comments.php');
    exit;
}

require_once '../includes/header.php';

$stmt = $pdo->query("
    SELECT
        blog_comments.*,
        blog_posts.title AS post_title
    FROM blog_comments
    INNER JOIN blog_posts
        ON blog_comments.post_id = blog_posts.id
    ORDER BY blog_comments.created_at DESC
");

$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="mb-6">
    <h2 class="text-2xl font-bold">Blog Comments</h2>
    <p class="text-gray-500">Manage visitor comments and ratings.</p>
</div>

<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3">Blog Post</th>
                <th class="p-3">Name</th>
                <th class="p-3">Rating</th>
                <th class="p-3">Comment</th>
                <th class="p-3">Date</th>
                <th class="p-3">Action</th>
            </tr>
        </thead>

        <tbody>
        <?php if (count($comments) === 0): ?>
            <tr>
                <td colspan="6" class="p-4 text-center">
                    No comments found.
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($comments as $item): ?>
                <tr class="border-t">
                    <td class="p-3">
                        <?= htmlspecialchars($item['post_title']) ?>
                    </td>

                    <td class="p-3">
                        <?= htmlspecialchars($item['name']) ?>
                    </td>

                    <td class="p-3">
                        <?= str_repeat('★', (int)$item['rating']) ?>
                    </td>

                    <td class="p-3">
                        <?= nl2br(htmlspecialchars($item['comment'])) ?>
                    </td>

                    <td class="p-3">
                        <?= htmlspecialchars($item['created_at']) ?>
                    </td>

                    <td class="p-3">
                        <form method="POST"
                              onsubmit="return confirm('Delete this comment?');">

                            <input type="hidden"
                                   name="delete_id"
                                   value="<?= (int)$item['id'] ?>">

                            <button type="submit"
                                    class="bg-red-500 text-white px-3 py-2 rounded">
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