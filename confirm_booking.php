<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = $_GET['booking_id'] ?? 0;
$pay_later = $_GET['pay_later'] ?? 0;

if($booking_id) {
    if($pay_later) {
        // Update booking status to confirmed (pending payment)
        $conn->query("UPDATE bookings SET status='confirmed', payment_status='pending' WHERE id=$booking_id AND user_id=" . $_SESSION['user_id']);
    }
    
    // Clear session
    unset($_SESSION['pending_booking_id']);
    unset($_SESSION['payment_amount']);
    unset($_SESSION['payment_description']);
    
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Booking Confirmed - PhotoFrame Pro</title>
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
            .success-container {
                max-width: 500px;
                width: 100%;
                background: white;
                border-radius: 30px;
                padding: 40px;
                text-align: center;
                animation: slideUp 0.5s ease;
            }
            @keyframes slideUp {
                from { opacity: 0; transform: translateY(50px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .success-icon {
                font-size: 80px;
                color: #28a745;
                margin-bottom: 20px;
            }
            .btn {
                display: inline-block;
                padding: 12px 30px;
                background: linear-gradient(135deg, #ff6b35, #ffaa00);
                color: white;
                text-decoration: none;
                border-radius: 50px;
                margin-top: 20px;
                margin-right: 10px;
            }
            .payment-details {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 15px;
                margin: 20px 0;
                text-align: left;
            }
        </style>
    </head>
    <body>
        <div class="success-container">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 style="color: #28a745;">Booking Confirmed!</h2>
            <p>Your booking #<?php echo $booking_id; ?> has been confirmed.</p>
            
            <div class="payment-details">
                <h3><i class="fas fa-info-circle"></i> Payment Instructions:</h3>
                <p>Please complete your payment within 24 hours to secure your booking.</p>
                <hr>
                <p><strong>Bank Transfer Details:</strong></p>
                <p>🏦 BPI: 1234-5678-90<br>
                🏦 BDO: 9876-5432-10<br>
                📧 Email proof to: photoframe@gmail.com</p>
                <hr>
                <p><strong>Reference:</strong> BOOKING#<?php echo $booking_id; ?></p>
            </div>
            
            <a href="my_bookings.php" class="btn"><i class="fas fa-calendar-alt"></i> View My Bookings</a>
            <a href="index.php" class="btn" style="background:#666;"><i class="fas fa-home"></i> Back to Home</a>
        </div>
    </body>
    </html>
    <?php
} else {
    header("Location: my_bookings.php");
    exit();
}
?>