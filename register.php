<?php

require_once "db.php";
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];

    if($password != $confirmPassword){

        echo "<script>alert('Passwords do not match!');</script>";

    }
    else{

        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(fullname,email,password)
                VALUES('$fullname','$email','$password')";

        if($conn->query($sql)==TRUE){

            echo "<script>
                    alert('Registration Successful!');
                    window.location='index.php';
                  </script>";

        }else{

            echo "<script>alert('Email already exists!');</script>";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Haven | Register</title>

<link rel="stylesheet" href="login.css">

</head>

<body>

<div class="login-container">

<div class="login-card">

<div class="login-header">

<img src="logofinal.png">

<h2>Create Account</h2>

<p>Join Book Haven and start your reading journey.</p>

</div>

<form method="POST">

<div class="input-group">

<label>Full Name</label>

<input type="text" name="fullname" required>

</div>

<div class="input-group">

<label>Email</label>

<input type="email" name="email" required>

</div>

<div class="input-group">

<label>Password</label>

<input type="password" name="password" required>

</div>

<div class="input-group">

<label>Confirm Password</label>

<input type="password" name="confirmPassword" required>

</div>

<button class="login-btn" type="submit">

Create Account

</button>

<div class="register-link">

<p>Already have an account?</p>

<a href="login.php">Sign In</a>

</div>

</form>

</div>

</div>

</body>

</html>