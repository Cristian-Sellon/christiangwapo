<?php
include 'config.php';

// Create admin account
$email = 'admin@photoframe.com';
$password = password_hash('password123', PASSWORD_DEFAULT);

// First, delete any existing admin with this email
$conn->query("DELETE FROM users WHERE email='$email'");

// Insert new admin
$sql = "INSERT INTO users (name, email, password, role) VALUES ('Administrator', '$email', '$password', 'admin')";

if($conn->query($sql)) {
    echo "<h2 style='color:green'>✅ Admin Created!</h2>";
    echo "<p>Email: <strong>admin@photoframe.com</strong></p>";
    echo "<p>Password: <strong>password123</strong></p>";
    echo "<a href='admin_login.php'>Click here to login</a>";
} else {
    echo "Error: " . $conn->error;
}
?>