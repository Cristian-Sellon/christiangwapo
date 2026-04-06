<?php
include 'config.php';

// Check if admin exists
$check = $conn->query("SELECT * FROM users WHERE role='admin'");
if($check->num_rows > 0) {
    echo "<h2>⚠️ Admin Already Exists</h2>";
    echo "<a href='login.php'>Go to Login</a>";
    exit();
}

// Create admin
$name = "Super Admin";
$email = "admin@photoframe.com";
$password = password_hash("Admin@123", PASSWORD_DEFAULT);
$role = "admin";

$sql = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";

if($conn->query($sql)) {
    echo "<h2 style='color:green'>✅ Admin Created Successfully!</h2>";
    echo "<p><strong>Email:</strong> admin@photoframe.com</p>";
    echo "<p><strong>Password:</strong> Admin@123</p>";
    echo "<a href='login.php'>Go to Login</a>";
} else {
    echo "Error: " . $conn->error;
}
?>