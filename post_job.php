<?php
include("../config/db.php");
include("../includes/auth.php");

if($_POST){
$title=$_POST['title'];
$desc=$_POST['description'];

$conn->query("INSERT INTO jobs(title,description)
VALUES('$title','$desc')");

echo "Job Posted!";
}
?>

<form method="post">
<input name="title">
<textarea name="description"></textarea>
<button>Post</button>
</form>