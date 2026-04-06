<?php
include 'config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "Access denied";
    exit();
}

if(isset($_POST['id']) && isset($_POST['status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    $sql = "UPDATE bookings SET status='$status' WHERE id=$id";
    
    if($conn->query($sql)) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "missing parameters";
}
?>