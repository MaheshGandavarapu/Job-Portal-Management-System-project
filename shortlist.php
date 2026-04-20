<?php
include("../config/db.php");

$id=$_GET['id'];

$conn->query("UPDATE applications SET status='Shortlisted' WHERE id='$id'");

header("Location: view_applicants.php");
?>