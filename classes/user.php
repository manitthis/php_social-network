<?php
require_once 'Database.php';

class User extends Database {

    public function register($data) {
        $conn = $this->conn;  // Use the connection property from Database class

        // Extract and sanitize
        $fullName = trim($data['full_name']);
        $email = trim($data['email']);
        $password = $data['password'];
        $age = (int) $data['age'];

        // Profile pic should be handled separately via $_FILES and passed as a path string here
        $profilePic = isset($data['profile_pic']) ? trim($data['profile_pic']) : null;

        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if (!$stmt) {
            return ['success' => false, 'message' => 'Database error: ' . $conn->error];
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            return ['success' => false, 'message' => 'Email already exists'];
        }
        $stmt->close();

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, age, profile_pic) VALUES (?, ?, ?, ?, ?)");
        if (!$stmt) {
            return ['success' => false, 'message' => 'Database error: ' . $conn->error];
        }
        $stmt->bind_param("sssis", $fullName, $email, $hashedPassword, $age, $profilePic);

        if ($stmt->execute()) {
            $userId = $stmt->insert_id;
            $stmt->close();
            return ['success' => true, 'user_id' => $userId];
        } else {
            $stmt->close();
            return ['success' => false, 'message' => 'Registration failed'];
        }
    }

    public function login($email, $password) {
        $conn = $this->conn;

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        if (!$stmt) {
            return ['success' => false, 'message' => 'Database error: ' . $conn->error];
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $stmt->close();

            if (password_verify($password, $user['password'])) {
                unset($user['password']); // Remove password hash before returning
                return ['success' => true, 'user' => $user];
            } else {
                return ['success' => false, 'message' => 'Incorrect password'];
            }
        }
        $stmt->close();

        return ['success' => false, 'message' => 'User not found'];
    }

    public function getUser($id) {
        $conn = $this->conn;

        $stmt = $conn->prepare("SELECT id, full_name, email, age, profile_pic FROM users WHERE id = ?");
        if (!$stmt) return null;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $user = $result->fetch_assoc();
        $stmt->close();
        return $user;
    }

    public function updateProfile($id, $name, $age, $picPath = null) {
        $conn = $this->conn;

        if ($picPath) {
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, age = ?, profile_pic = ? WHERE id = ?");
            if (!$stmt) return false;
            $stmt->bind_param("sisi", $name, $age, $picPath, $id);
        } else {
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, age = ? WHERE id = ?");
            if (!$stmt) return false;
            $stmt->bind_param("sii", $name, $age, $id);
        }

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }
}
