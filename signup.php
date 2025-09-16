<?php
require_once "User.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = new User();
    $message = $user->register($_POST["fullname"], $_POST["email"], $_POST["password"], $_POST["age"], $_FILES["profile_pic"]);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Signup</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { width: 400px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; }
        input, button { width: 100%; padding: 10px; margin: 8px 0; }
        button { background: #28a745; color: #fff; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        .msg { color: red; font-weight: bold; }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function(){
            $("form").submit(function(){
                let email = $("#email").val();
                let password = $("#password").val();
                if(email == "" || password == ""){
                    alert("Email and Password required!");
                    return false;
                }
                if(password.length < 6){
                    alert("Password must be at least 6 characters!");
                    return false;
                }
                return true;
            });
        });
    </script>
</head>
<body>
    <div class="container">
        <h2>Signup</h2>
        <form method="post" enctype="multipart/form-data">
            <input type="text" name="fullname" placeholder="Full Name" required>
            <input type="email" id="email" name="email" placeholder="Email" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <input type="number" name="age" placeholder="Age" required>
            <input type="file" name="profile_pic" required>
            <button type="submit">Signup</button>
        </form>
        <p class="msg"><?= $message ?></p>
    </div>
</body>
</html>
