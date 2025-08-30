<?php
session_start();
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

if (!isset($_POST['post_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Post ID required']);
    exit;
}

$postId = (int) $_POST['post_id'];

$likes = $post->likePost($postId);

if ($likes !== false) {
    echo json_encode(['success' => true, 'likes' => $likes]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to update likes']);
}
