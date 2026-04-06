<?php
include 'config.php';
if($_SESSION['role'] != 'admin') die("Access denied");
// Show all users, option to delete/make admin
?>