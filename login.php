<?php
require_once "User.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = new User();
    $result = $user->login($_POST["email"], $_POST["password"]);

    if ($result === true) {
    
        session_start();
        $_SESSION["email"] = $_POST["email"];
        header("Location: profile.php");
        exit;
    } else {
    
        $message = $result;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php if($message != ""): ?>
        <p style="color:red;"><?= $message ?></p>
    <?php endif; ?>
    <form method="POST" action="">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="submit" value="Login">
    </form>
</body>
</html>
