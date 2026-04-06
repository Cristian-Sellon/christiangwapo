<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'event_photography';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start();
?>