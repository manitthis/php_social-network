<?php
require 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = new User();
$post = new Post();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userInfo = $user->getUser($_SESSION['user_id']);
$posts = $post->getPostsByUser($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile - <?= htmlspecialchars($userInfo['full_name']) ?></title>
    <style>
      body { font-family: Arial; max-width: 800px; margin: auto; padding: 20px; }
      .profile-header { display: flex; align-items: center; gap: 20px; }
      .profile-pic { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; }
      .post { border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; border-radius: 6px; }
      .post img { max-width: 100%; height: auto; border-radius: 6px; }
      .actions button { margin-right: 10px; }
    </style>
</head>
<body>

<h1>Welcome, <?= htmlspecialchars($userInfo['full_name']) ?></h1>

<div class="profile-header">
    <img src="<?= htmlspecialchars($userInfo['profile_pic'] ?: 'default-avatar.png') ?>" alt="Profile Picture" class="profile-pic" />
    <div>
        <p><strong>Email:</strong> <?= htmlspecialchars($userInfo['email']) ?></p>
        <p><strong>Age:</strong> <?= (int)$userInfo['age'] ?></p>
        <a href="edit_profile.php">Edit Profile</a> | <a href="logout.php">Logout</a>
    </div>
</div>

<hr />

<h2>Create a New Post</h2>
<form method="POST" action="add_post.php" enctype="multipart/form-data">
    <textarea name="description" placeholder="What's on your mind?" required style="width:100%; height:80px;"></textarea><br/>
    <input type="file" name="image" accept="image/*" /><br/><br/>
    <button type="submit">Post</button>
</form>

<hr />

<h2>Your Posts</h2>
<?php if ($posts): ?>
    <?php foreach ($posts as $p): ?>
        <div class="post" id="post-<?= (int)$p['id'] ?>">
            <p><?= nl2br(htmlspecialchars($p['description'])) ?></p>
            <?php if (!empty($p['image_path'])): ?>
                <img src="<?= htmlspecialchars($p['image_path']) ?>" alt="Post Image" />
            <?php endif; ?>
            <div class="actions">
                <button onclick="likePost(<?= (int)$p['id'] ?>)">👍 <span id="like-count-<?= (int)$p['id'] ?>"><?= (int)$p['likes'] ?></span></button>
                <button onclick="dislikePost(<?= (int)$p['id'] ?>)">👎 <span id="dislike-count-<?= (int)$p['id'] ?>"><?= (int)$p['dislikes'] ?></span></button>
                <form method="POST" action="delete_post.php" style="display:inline;" onsubmit="return confirm('Delete this post?');">
                    <input type="hidden" name="post_id" value="<?= (int)$p['id'] ?>" />
                    <button type="submit">Delete</button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>You have no posts yet.</p>
<?php endif; ?>

<!-- ✅ AJAX Script for Likes/Dislikes -->
<script>
function likePost(postId) {
    fetch('like_post.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'post_id=' + encodeURIComponent(postId)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('like-count-' + postId).textContent = data.likes;
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(err => {
        console.error('Like AJAX Error:', err);
    });
}

function dislikePost(postId) {
    fetch('dislike_post.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'post_id=' + encodeURIComponent(postId)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Optionally update a visible dislike count
            let countEl = document.getElementById('dislike-count-' + postId);
            if (countEl) {
                countEl.textContent = parseInt(countEl.textContent) + 1;
            }
        } else {
            alert('Error: ' + data.error);
        }
    })
    .catch(err => {
        console.error('Dislike AJAX Error:', err);
    });
}
</script>

</body>
</html>
