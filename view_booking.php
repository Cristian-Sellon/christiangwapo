<?php
include 'config.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$result = $conn->query("
    SELECT bookings.*, users.name as user_name, users.email as user_email, packages.name as pkg_name, packages.description 
    FROM bookings 
    JOIN users ON bookings.user_id = users.id 
    JOIN packages ON bookings.package_id = packages.id 
    WHERE bookings.id = $id
");

$booking = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Booking #<?php echo $id; ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .booking-details {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-top: 20px;
        }
        .detail-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .detail-label {
            font-weight: bold;
            width: 200px;
            color: #555;
        }
        .detail-value {
            flex: 1;
            color: #333;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            background: #666;
        }
    </style>
</head>
<body>
<div class="navbar">
    <a href="index.php">Home</a>
    <a href="admin.php">Admin Panel</a>
    <a href="logout.php">Logout</a>
</div>

<div class="container">
    <h2><i class="fas fa-eye"></i> Booking Details #<?php echo $id; ?></h2>
    
    <div class="booking-details">
        <div class="detail-row">
            <div class="detail-label">Customer Name:</div>
            <div class="detail-value"><?php echo $booking['user_name']; ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Email:</div>
            <div class="detail-value"><?php echo $booking['user_email']; ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Package:</div>
            <div class="detail-value"><?php echo $booking['pkg_name']; ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Event Date:</div>
            <div class="detail-value"><?php echo date('F j, Y', strtotime($booking['event_date'])); ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Event Type:</div>
            <div class="detail-value"><?php echo $booking['event_type']; ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Location:</div>
            <div class="detail-value"><?php echo $booking['location'] ?: 'Not specified'; ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Hours:</div>
            <div class="detail-value"><?php echo $booking['hours']; ?> hours</div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Total Price:</div>
            <div class="detail-value">$<?php echo $booking['total_price']; ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Status:</div>
            <div class="detail-value">
                <span class="status-<?php echo $booking['status']; ?>"><?php echo $booking['status']; ?></span>
            </div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Special Requests:</div>
            <div class="detail-value"><?php echo $booking['special_requests'] ?: 'No special requests'; ?></div>
        </div>
        <div class="detail-row">
            <div class="detail-label">Booked On:</div>
            <div class="detail-value"><?php echo date('F j, Y g:i A', strtotime($booking['created_at'])); ?></div>
        </div>
    </div>
    
    <a href="admin.php" class="btn back-btn"><i class="fas fa-arrow-left"></i> Back to Admin Panel</a>
</div>
</body>
</html>