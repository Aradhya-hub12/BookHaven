<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["fullname"] = $user["fullname"];
            $_SESSION["email"] = $user["email"];

            header("Location: index.php");
            exit();

        } else {

            echo "<script>alert('Incorrect Password!');</script>";

        }

    } else {

        echo "<script>alert('Email not found!');</script>";

    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Haven | Login</title>

    <link rel="stylesheet" href="login.css">
</head>

<body>
    <div class="login-container">
        <div class="login-card">
             <div class="login-header">

        <img src="logofinal.png" alt="Book Haven Logo">

        <h2>Welcome Back!</h2>

        <p>Sign in to continue your reading journey.</p>

    </div>
    <form class="login-form" method="POST" action="">
        <div class="input-group">

        <label for="email">Email Address</label>

        <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>
        <div class="input-group">

        <label for="password">Password</label>

        <input type="password" id="password" name="password" placeholder="Enter your password" required>

          </div>
        <div class="options">

    <div class="remember">

        <input type="checkbox" id="remember">

        <label for="remember">Remember Me</label>

    </div>

    <a href="#" class="forgot-password">
        Forgot Password?
    </a>

</div>
<p>Testing form...</p>
<button class="login-btn" type="submit">
    Sign In
</button>
<div class="register-link">

    <p>New to Book Haven?</p>

    <a href="register.php">Create an Account</a>

</div>
    </form>
        </div>
    </div>

</body>

</html>