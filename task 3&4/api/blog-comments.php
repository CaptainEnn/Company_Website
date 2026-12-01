
<?php
header('Content-Type: application/json');

require_once '../config/database.php';

try {

    // GET: Load comments for a blog post
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $postId = filter_var(
            $_GET['post_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        if (!$postId) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid post ID']);
            exit;
        }

        $stmt = $pdo->prepare("
            SELECT id, name, rating, comment, created_at
            FROM blog_comments
            WHERE post_id = ?
            ORDER BY created_at DESC
        ");

        $stmt->execute([$postId]);
        $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare("
            SELECT COUNT(*) AS total,
                   COALESCE(AVG(rating), 0) AS average_rating
            FROM blog_comments
            WHERE post_id = ?
        ");

        $stmt->execute([$postId]);
        $ratingData = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode([
            'comments' => $comments,
            'total' => (int)$ratingData['total'],
            'average_rating' => round(
                (float)$ratingData['average_rating'],
                1
            )
        ]);

        exit;
    }

    // POST: Submit a comment
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $postId = filter_var(
            $_POST['post_id'] ?? '',
            FILTER_VALIDATE_INT
        );

        $name = trim($_POST['name'] ?? '');
        $comment = trim($_POST['comment'] ?? '');

        $rating = filter_var(
            $_POST['rating'] ?? '',
            FILTER_VALIDATE_INT
        );

        // Validate submitted data
        if (!$postId) {
            throw new Exception('Missing or invalid post ID.');
        }

        if ($name === '') {
            throw new Exception('Please enter your name.');
        }

        if ($comment === '') {
            throw new Exception('Please enter a comment.');
        }

        if ($rating === false || $rating < 1 || $rating > 5) {
            throw new Exception('Please select a valid rating.');
        }

        if (mb_strlen($name) > 100 || mb_strlen($comment) > 2000) {
            throw new Exception('Your input is too long.');
        }

        // Check whether the post exists
        $stmt = $pdo->prepare("
            SELECT id FROM blog_posts WHERE id = ?
        ");

        $stmt->execute([$postId]);

        if (!$stmt->fetch()) {
            throw new Exception('The selected blog post does not exist.');
        }

        // Insert comment
        $stmt = $pdo->prepare("
            INSERT INTO blog_comments
                (post_id, name, rating, comment)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $postId,
            $name,
            $rating,
            $comment
        ]);

        echo json_encode([
            'success' => true,
            'message' => 'Comment submitted successfully!'
        ]);

        exit;
    }

    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);

} catch (Exception $e) {

    http_response_code(400);

    echo json_encode([
        'error' => $e->getMessage()
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    // Show the actual database error while developing locally
    echo json_encode([
        'error' => 'Database error: ' . $e->getMessage()
    ]);

} catch (Exception $e) {

    http_response_code(400);

    echo json_encode([
        'error' => $e->getMessage()
    ]);
}