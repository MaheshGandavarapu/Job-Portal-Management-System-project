<?php
include("../config/db.php");
include("../includes/auth.php");

$res=$conn->query("SELECT * FROM jobs");

while($job=$res->fetch_assoc()){
echo $job['title'];
echo "<a href='delete_job.php?id=".$job['id']."'>Delete</a>";
}
?>