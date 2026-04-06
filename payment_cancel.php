<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = $_SESSION['payment_booking_id'] ?? 0;

// Update booking status
if($booking_id) {
    $conn->query("UPDATE bookings SET payment_status='cancelled' WHERE id=$booking_id");
}

// Clear session
unset($_SESSION['payment_intent_id']);
unset($_SESSION['payment_booking_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Cancelled - PhotoFrame Pro</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .cancel-container {
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 30px;
            box-shadow: 0 25px 45px rgba(0,0,0,0.2);
            padding: 40px;
            text-align: center;
            animation: slideUp 0.5s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .cancel-icon {
            font-size: 80px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        h2 {
            color: #dc3545;
            margin-bottom: 15px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #ff6b35, #ffaa00);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="cancel-container">
        <div class="cancel-icon">
            <i class="fas fa-times-circle"></i>
        </div>
        <h2>Payment Cancelled</h2>
        <p>Your payment was cancelled. You can try again or contact us for assistance.</p>
        <a href="my_bookings.php" class="btn"><i class="fas fa-arrow-left"></i> Return to Bookings</a>
    </div>
</body>
</html>