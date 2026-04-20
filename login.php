<?php
session_start();
include("../config/db.php");

if($_POST){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $res=$conn->query("SELECT * FROM users WHERE email='$email'");
    $user=$res->fetch_assoc();

    if($user && password_verify($pass,$user['password'])){
        $_SESSION['user']=$user;

        if($user['role']=="student"){
            header("Location: dashboard.php");
        }else if($user['role']=="employer"){
            header("Location: ../employer/dashboard.php");
        }else{
            header("Location: ../admin/dashboard.php");
        }
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="center-box">

<h2>Welcome Back 👋</h2>

<form method="post">

<input name="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>

<button class="btn">Login</button>

</form>

<p>Don't have account? <a href="register.php">Register</a></p>

</div>

</body>
</html>