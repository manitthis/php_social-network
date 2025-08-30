

<?php
require_once 'Database.php';

class Post extends Database {

    public function addPost($userId, $description, $imagePath) {
        $conn = $this->connect();
        $stmt = $conn->prepare("INSERT INTO posts (user_id, description, image_path, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iss", $userId, $description, $imagePath);
        return $stmt->execute();
    }

    public function getPostsByUser($userId) {
        $conn = $this->connect();
        $stmt = $conn->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function deletePost($postId, $userId) {
        $conn = $this->connect();

        // Check if the user owns the post
        $check = $conn->prepare("SELECT id FROM posts WHERE id = ? AND user_id = ?");
        $check->bind_param("ii", $postId, $userId);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows === 0) {
            return false; // Not authorized
        }

        $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->bind_param("i", $postId);
        return $stmt->execute();
    }

    public function likePost($postId) {
        $conn = $this->connect();

        $stmt = $conn->prepare("UPDATE posts SET likes = likes + 1 WHERE id = ?");
        $stmt->bind_param("i", $postId);
        if ($stmt->execute()) {
            $stmt = $conn->prepare("SELECT likes FROM posts WHERE id = ?");
            $stmt->bind_param("i", $postId);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();
            return $result['likes'];
        }
        return false;
    }

    public function dislikePost($postId) {
        $conn = $this->connect();
        $stmt = $conn->prepare("UPDATE posts SET dislikes = dislikes + 1 WHERE id = ?");
        $stmt->bind_param("i", $postId);
        return $stmt->execute();
    }
}

