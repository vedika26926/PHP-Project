<?php
require_once "db.php";

class User {
    private $db;

    public function __construct() {
        $this->db = (new Database())->conn;
    }

    // Register method
    public function register($fullname, $email, $password, $age, $profile_pic) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) return "Email already exists!";

        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $filename = uniqid() . "_" . basename($profile_pic["name"]);
        $targetFile = $targetDir . $filename;
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        if (!in_array($fileType, ["jpg", "jpeg", "png"])) return "Only JPG, JPEG, PNG files are allowed.";
        if ($profile_pic["size"] > 2000000) return "File size must be less than 2MB.";

        move_uploaded_file($profile_pic["tmp_name"], $targetFile);

        $stmt = $this->db->prepare("INSERT INTO users (fullname, email, password, age, profile_pic) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $fullname, $email, $hashed_password, $age, $filename);
        if ($stmt->execute()) return "Registration Successful!";
        else return "Error: " . $stmt->error;
    }

    // Login method
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT id, password FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row["password"])) {
                if (session_status() == PHP_SESSION_NONE) session_start();
                $_SESSION["user_id"] = $row["id"];
                return true;
            } else return "Invalid password!";
        } else return "Email not found!";
    }

    // Get user details
    public function getUser($id) {
        $stmt = $this->db->prepare("SELECT fullname, email, age, profile_pic FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Add post
    public function addPost($user_id, $content) {
        $stmt = $this->db->prepare("INSERT INTO posts (user_id, content, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $user_id, $content);
        return $stmt->execute();
    }

    // Get posts
    public function getPosts($user_id) {
        $stmt = $this->db->prepare("SELECT content, created_at FROM posts WHERE user_id=? ORDER BY created_at DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>
