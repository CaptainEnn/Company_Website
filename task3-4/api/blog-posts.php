<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

try {

    if (isset($_GET['id'])) {

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || $id <= 0) {
            http_response_code(400);

            echo json_encode([
                'success' => false,
                'message' => 'Invalid article ID.'
            ]);
            exit;
        }

        $stmt = $pdo->prepare("
            SELECT *
            FROM blog_posts
            WHERE id = ?
        ");

        $stmt->execute([$id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$post) {
            http_response_code(404);

            echo json_encode([
                'success' => false,
                'message' => 'Article not found.'
            ]);
            exit;
        }

        echo json_encode([
            'success' => true,
            'post' => $post
        ]);

    } else {

        $stmt = $pdo->query("
            SELECT *
            FROM blog_posts
            ORDER BY created_at DESC
        ");

        echo json_encode([
            'success' => true,
            'posts' => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ]);
    }

} catch (Throwable $e) {

    error_log('Blog API Error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Could not load blog articles.'
    ]);
}