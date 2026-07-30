<?php
session_start();
require_once "db.php";

// If user is not logged in
if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION["email"];

// Get user details from database
$sql = "SELECT fullname, email, created_at FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User not found!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Book Haven</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#F8E8E8;
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
        }

        .profile-card{
            width:450px;
            background:#fff;
            padding:35px;
            border-radius:15px;
            box-shadow:0 5px 20px rgba(0,0,0,.1);
            text-align:center;
        }

        .profile-card img{
            width:100px;
            height:100px;
            border-radius:50%;
            margin-bottom:20px;
        }

        h2{
            color:#4B5D8C;
            margin-bottom:25px;
        }

        .info{
            text-align:left;
            margin:15px 0;
            font-size:18px;
        }

        .info span{
            font-weight:bold;
            color:#4B5D8C;
        }

        .btn{
            display:inline-block;
            margin-top:25px;
            padding:12px 25px;
            background:#4B5D8C;
            color:white;
            text-decoration:none;
            border-radius:8px;
            transition:.3s;
        }

        .btn:hover{
            background:#34456d;
        }

    </style>

</head>

<body>

<div class="profile-card">

    <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="Profile">

    <h2>My Profile</h2>

    <div class="info">
        <span>Full Name:</span><br>
        <?php echo htmlspecialchars($user["fullname"]); ?>
    </div>

    <div class="info">
        <span>Email:</span><br>
        <?php echo htmlspecialchars($user["email"]); ?>
    </div>

    <div class="info">
        <span>Member Since:</span><br>
        <?php echo date("d M Y", strtotime($user["created_at"])); ?>
    </div>

    <a href="index.php" class="btn">Back to Home</a>

</div>

</body>
</html>