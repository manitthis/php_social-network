<?php
session_start();
require_once __DIR__ . '/config.php';  // Make sure this loads your User and Post classes

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$post = new Post();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $description = trim($_POST['description'] ?? '');

    // Handle image upload if any
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['image']['type'], $allowedTypes)) {
            die('Invalid image type. Allowed: JPG, PNG, GIF.');
        }
        if ($_FILES['image']['size'] > 2 * 1024 * 1024) { // 2MB limit
            die('Image size exceeds 2MB limit.');
        }

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $newFileName = uniqid('post_img_', true) . '.' . $ext;
        $uploadDir = __DIR__ . '/uploads/posts/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $destination = $uploadDir . $newFileName;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            die('Failed to move uploaded image.');
        }

        // Save relative path to DB
        $imagePath = 'uploads/posts/' . $newFileName;
    }

    $result = $post->addPost($userId, $description, $imagePath);

    if ($result) {
        header('Location: profile.php'); // Redirect to profile or feed page
        exit;
    } else {
        echo "Failed to add post. Try again.";
    }
} else {
    // If accessed directly, redirect or show form
    header('Location: profile.php');
    exit;
}
