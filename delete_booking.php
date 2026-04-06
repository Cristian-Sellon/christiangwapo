<?php
include 'config.php';
if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){
    $id = $_GET['id'];
    $conn->query("DELETE FROM bookings WHERE id=$id");
    header("Location: admin.php");
} else {
    header("Location: login.php");
}
?>