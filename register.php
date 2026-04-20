<?php
include("../config/db.php");

if($_POST){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users(name,email,password,role)
    VALUES('$name','$email','$pass','student')");

    echo "<script>alert('Registered Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="center-box">

<h2>Create Account</h2>

<form method="post">

<input name="name" placeholder="Full Name" required>
<input name="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>

<button class="btn">Register</button>

</form>

<p>Already have account? <a href="login.php">Login</a></p>

</div>

</body>
</html>