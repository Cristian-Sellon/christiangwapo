<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="navbar">
    <a href="index.php">Home</a>
    <?php if(isset($_SESSION['user_id'])) echo '<a href="my_bookings.php">My Bookings</a>'; ?>
    <a href="contact.php">Contact</a>
    <?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin') echo '<a href="admin.php">Admin Panel</a>'; ?>
    <?php if(isset($_SESSION['user_id'])) echo '<a href="logout.php">Logout</a>'; else echo '<a href="login.php">Login</a>'; ?>
</div>

<div class="container">
    <h2><i class="fas fa-envelope"></i> Contact Us</h2>
    
    <?php
    if(isset($_POST['submit_contact'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $message = $_POST['message'];
        $conn->query("INSERT INTO contacts (name, email, message) VALUES ('$name','$email','$message')");
        echo "<div class='alert alert-success'>✅ Message sent! We'll reply within 24 hours.</div>";
    }
    ?>
    
    <form method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" rows="5" placeholder="Your Message..." required></textarea>
        <button type="submit" name="submit_contact"><i class="fas fa-paper-plane"></i> Send Message</button>
    </form>
</div>
</body>
</html>