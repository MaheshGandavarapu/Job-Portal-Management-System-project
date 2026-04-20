<?php
include("../config/db.php");

$res=$conn->query("
SELECT users.name,jobs.title,applications.id
FROM applications
JOIN users ON users.id=applications.user_id
JOIN jobs ON jobs.id=applications.job_id
");

while($row=$res->fetch_assoc()){
echo $row['name']." applied for ".$row['title'];
echo "<a href='shortlist.php?id=".$row['id']."'>Shortlist</a>";
}
?>