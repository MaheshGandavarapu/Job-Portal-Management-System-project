<?php
include("../config/db.php");
session_start();

// Check job id
if(!isset($_GET['id'])){
    echo "Invalid Job!";
    exit();
}

$job_id = $_GET['id'];

// Handle form submit
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $skills = $_POST['skills'];
    $exp = $_POST['experience'];
    $edu = $_POST['education'];
    $address = $_POST['address'];
    $cover = $_POST['cover'];

    // 🔥 SAFE FILE UPLOAD FIX
    $originalName = $_FILES['resume']['name'];
    $tmp = $_FILES['resume']['tmp_name'];

    // Get extension
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    // Allow only safe file types
    $allowed = ['pdf','doc','docx'];
    if(!in_array($extension, $allowed)){
        echo "Only PDF/DOC/DOCX allowed!";
        exit();
    }

    // Create unique file name (fix for 404 issue)
    $newFileName = time() . "_" . rand(1000,9999) . "." . $extension;

    $uploadPath = "../assets/uploads/" . $newFileName;

    if(!move_uploaded_file($tmp, $uploadPath)){
        echo "Resume upload failed!";
        exit();
    }

    $user_id = $_SESSION['user']['id'];

    // INSERT INTO DB
    $conn->query("INSERT INTO applications
    (user_id, job_id, name, email, phone, skills, experience, education, address, resume, cover, status)
    VALUES
    ('$user_id','$job_id','$name','$email','$phone','$skills','$exp','$edu','$address','$newFileName','$cover','Applied')");

    header("Location: success.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Apply Job</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#1e3c72,#2a5298);
}

/* CENTER FORM */
.center-box {
    width: 400px;
    margin: 60px auto;
    padding: 30px;
    border-radius: 15px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    text-align: center;
}

/* INPUT */
input, textarea {
    width: 90%;
    padding: 10px;
    margin: 10px;
    border-radius: 10px;
    border: none;
}

/* BUTTON */
.btn {
    padding: 10px 20px;
    border-radius: 20px;
    border: none;
    background: linear-gradient(45deg,#ff6a00,#ee0979);
    color: white;
    cursor: pointer;
}

label {
    display:block;
    margin-top:10px;
    color:white;
}
</style>

</head>

<body>

<div class="center-box">

<h2>Apply for Job 💼</h2>

<form method="post" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="phone" placeholder="Phone Number" required>

<input type="text" name="skills" placeholder="Skills (Java, PHP, etc)" required>

<input type="number" name="experience" placeholder="Experience (Years)" required>

<input type="text" name="education" placeholder="Education (B.Tech, MCA)" required>

<textarea name="address" placeholder="Address"></textarea>

<textarea name="cover" placeholder="Cover Letter"></textarea>

<label>Upload Resume</label>
<input type="file" name="resume" required>

<button class="btn">Submit Application</button>

</form>

</div>

</body>
</html>