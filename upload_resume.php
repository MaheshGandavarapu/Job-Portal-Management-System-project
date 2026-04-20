<?php
include("../config/db.php");
session_start();

if(isset($_FILES['resume'])){
    $file = $_FILES['resume']['name'];
    $tmp = $_FILES['resume']['tmp_name'];

    $path = "../assets/uploads/".$file;
    move_uploaded_file($tmp, $path);

    $id = $_SESSION['user']['id'];
    $conn->query("UPDATE users SET resume='$file' WHERE id='$id'");

    echo "Resume Uploaded!";
}
?>

<form method="post" enctype="multipart/form-data" class="card">
<input type="file" name="resume" required>
<button class="btn">Upload Resume</button>
</form>