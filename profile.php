<?php
require_once "User.php";
session_start();
var_dump($_SESSION);

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user = new User();
$data = $user->getUser($_SESSION["user_id"]);

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["post_content"])) {
    if ($user->addPost($_SESSION["user_id"], $_POST["post_content"])) {
        $message = "Post added successfully!";
    } else {
        $message = "Error adding post.";
    }
}

$posts = $user->getPosts($_SESSION["user_id"]);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { width: 500px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; }
        img { border-radius: 50%; width: 120px; height: 120px; }
        textarea { width: 100%; height: 80px; padding: 10px; margin: 10px 0; }
        button { padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        .post { background: #f9f9f9; padding: 10px; margin: 10px 0; border-radius: 6px; }
        .msg { color: green; font-weight: bold; }
        a { display: block; margin-top: 10px; text-decoration: none; color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome, <?= $data["fullname"] ?></h2>
        <img src="uploads/<?= $data["profile_pic"] ?>" alt="Profile Picture"><br>
        <p>Email: <?= $data["email"] ?></p>
        <p>Age: <?= $data["age"] ?></p>

        <form method="post">
            <textarea name="post_content" placeholder="What's on your mind?" required></textarea>
            <button type="submit">Post</button>
        </form>
        <p class="msg"><?= $message ?></p>

        <h3>Your Posts</h3>
        <?php while($row = $posts->fetch_assoc()): ?>
            <div class="post">
                <p><?= htmlspecialchars($row["content"]) ?></p>
                <small><?= $row["created_at"] ?></small>
            </div>
        <?php endwhile; ?>

        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
