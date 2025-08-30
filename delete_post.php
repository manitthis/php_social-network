<?php
session_start();
require_once 'config.php';

// Only allow logged-in users
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Validate input
if (!isset($_POST['post_id'])) {
    header('Location: profile.php');
    exit;
}

$postId = (int) $_POST['post_id'];
$userId = (int) $_SESSION['user_id'];

// Attempt to delete post
$deleted = $post->deletePost($postId, $userId);

if ($deleted) {
    // Optionally: delete image from filesystem
    // (only if you store image paths and want to clean up files)
    // $postDetails = $post->getPostById($postId);
    // if ($postDetails && !empty($postDetails['image_path'])) {
    //     @unlink(__DIR__ . '/' . $postDetails['image_path']);
    // }

    header('Location: profile.php');
    exit;
} else {
    echo "Failed to delete post or unauthorized action.";
}
