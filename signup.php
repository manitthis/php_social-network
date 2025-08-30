<?php
require 'config.php';
require_once 'classes/user.php';

$user = new User();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle uploaded profile picture
    $uploadDir = 'uploads/';
    $profilePicPath = null;

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $fileTmp = $_FILES['profile_pic']['tmp_name'];
        $fileName = basename($_FILES['profile_pic']['name']);
        $fileType = mime_content_type($fileTmp);
        $fileSize = $_FILES['profile_pic']['size'];

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        if (!in_array($fileType, $allowedTypes)) {
            $error = "Invalid file type. Only JPG, PNG, GIF allowed.";
        } elseif ($fileSize > $maxSize) {
            $error = "File too large. Max size is 2MB.";
        } else {
            $uniqueName = uniqid() . '_' . $fileName;
            $uploadPath = $uploadDir . $uniqueName;

            if (!move_uploaded_file($fileTmp, $uploadPath)) {
                $error = "Failed to upload profile picture.";
            } else {
                $profilePicPath = $uploadPath;
            }
        }
    }

    if (!$error) {
        $data = [
            'full_name'   => $_POST['full_name'],
            'email'       => $_POST['email'],
            'password'    => $_POST['password'],
            'age'         => $_POST['age'],
            'profile_pic' => $profilePicPath
        ];

        $result = $user->register($data);

        if ($result['success']) {
            header('Location: login.php');
            exit;
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <style>
        body { font-family: Arial; background: #f0f0f0; padding: 50px; }
        form {
            background: white;
            padding: 30px;
            width: 350px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input {
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<form method="POST" enctype="multipart/form-data">
    <h2>Sign Up</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <input type="text" name="full_name" placeholder="Full Name" required />
    <input type="email" name="email" placeholder="Email" required />
    <input type="password" name="password" placeholder="Password" required minlength="6" />
    <input type="number" name="age" placeholder="Age" min="13" required />
    <input type="file" name="profile_pic" accept="image/*" required />
    <button type="submit">Register</button>
</form>
</body>
</html>
