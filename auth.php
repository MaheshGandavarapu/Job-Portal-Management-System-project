<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: ../index.php");
    exit();
}

function checkRole($role){
    if($_SESSION['user']['role'] != $role){
        echo "Access Denied!";
        exit();
    }
}
?>