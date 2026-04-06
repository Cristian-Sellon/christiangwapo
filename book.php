<?php
include 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$package_id = $_POST['package_id'];
$event_date = $_POST['event_date'];
$event_type = $_POST['event_type'];
$location = $_POST['location'] ?? '';
$special_requests = $_POST['special_requests'] ?? '';
$hours = $_POST['hours'];
$total_price = $_POST['total_price'];

// Insert booking into database
$sql = "INSERT INTO bookings (user_id, package_id, event_date, event_type, location, special_requests, hours, total_price, status, payment_status) 
        VALUES ('$user_id','$package_id','$event_date','$event_type','$location','$special_requests','$hours','$total_price', 'pending', 'pending')";

if($conn->query($sql)) {
    $booking_id = $conn->insert_id;
    
    // Store booking ID in session for payment
    $_SESSION['pending_booking_id'] = $booking_id;
    $_SESSION['payment_amount'] = $total_price;
    $_SESSION['payment_description'] = "Photography Package Booking #$booking_id - $event_type";
    
    // Show payment options page
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Complete Payment - PhotoFrame Pro</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            .payment-container {
                max-width: 500px;
                width: 100%;
                background: white;
                border-radius: 30px;
                padding: 40px;
                text-align: center;
                box-shadow: 0 25px 45px rgba(0,0,0,0.2);
                animation: slideUp 0.5s ease;
            }
            @keyframes slideUp {
                from { opacity: 0; transform: translateY(50px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .success-icon {
                width: 80px;
                height: 80px;
                background: #28a745;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 20px;
            }
            .success-icon i {
                font-size: 40px;
                color: white;
            }
            .amount {
                font-size: 48px;
                font-weight: bold;
                color: #ff6b35;
                margin: 20px 0;
            }
            .payment-options {
                display: grid;
                gap: 15px;
                margin: 30px 0;
            }
            .payment-option {
                display: flex;
                align-items: center;
                padding: 20px;
                border: 2px solid #e0e0e0;
                border-radius: 20px;
                cursor: pointer;
                transition: all 0.3s;
                text-decoration: none;
                background: white;
            }
            .payment-option:hover {
                border-color: #ff6b35;
                background: #fff5f0;
                transform: translateY(-3px);
            }
            .payment-option i {
                font-size: 40px;
                margin-right: 20px;
            }
            .payment-option .info {
                flex: 1;
                text-align: left;
            }
            .payment-option .info h3 {
                margin: 0 0 5px 0;
                color: #333;
            }
            .payment-option .info p {
                margin: 0;
                color: #666;
                font-size: 12px;
            }
            .btn {
                display: inline-block;
                padding: 15px 30px;
                background: linear-gradient(135deg, #ff6b35, #ffaa00);
                color: white;
                text-decoration: none;
                border-radius: 50px;
                width: 100%;
                text-align: center;
                font-weight: bold;
                border: none;
                cursor: pointer;
                font-size: 16px;
                transition: all 0.3s;
            }
            .btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(255,107,53,0.3);
            }
            .btn-secondary {
                background: #666;
                margin-top: 10px;
            }
            .booking-info {
                background: #f8f9fa;
                padding: 15px;
                border-radius: 15px;
                margin: 20px 0;
                text-align: left;
            }
            .booking-info p {
                margin: 5px 0;
                color: #555;
            }
            .note {
                font-size: 12px;
                color: #999;
                margin-top: 20px;
                padding-top: 20px;
                border-top: 1px solid #eee;
            }
        </style>
    </head>
    <body>
        <div class="payment-container">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h2>Booking Created!</h2>
            <p>Booking #<?php echo $booking_id; ?> has been saved.</p>
            
            <div class="amount">₱<?php echo number_format($total_price, 2); ?></div>
            
            <div class="booking-info">
                <p><strong><i class="fas fa-calendar"></i> Event:</strong> <?php echo htmlspecialchars($event_type); ?></p>
                <p><strong><i class="fas fa-map-marker-alt"></i> Location:</strong> <?php echo htmlspecialchars($location) ?: 'To be confirmed'; ?></p>
                <p><strong><i class="fas fa-clock"></i> Hours:</strong> <?php echo $hours; ?> hours</p>
            </div>
            
            <p style="margin: 20px 0; color: #666;">Choose your payment method to confirm your booking:</p>
            
            <div class="payment-options">
                <button class="payment-option" onclick="processPayment('gcash')">
                    <i class="fas fa-mobile-alt" style="color: #00a859;"></i>
                    <div class="info">
                        <h3>GCash</h3>
                        <p>Pay using GCash wallet</p>
                    </div>
                    <i class="fas fa-chevron-right"></i>
                </button>
                
                <button class="payment-option" onclick="processPayment('maya')">
                    <i class="fas fa-wallet" style="color: #0066b3;"></i>
                    <div class="info">
                        <h3>Maya</h3>
                        <p>Pay using Maya wallet</p>
                    </div>
                    <i class="fas fa-chevron-right"></i>
                </button>
                
                <button class="payment-option" onclick="processPayment('card')">
                    <i class="fab fa-cc-visa" style="color: #1a1f71;"></i>
                    <div class="info">
                        <h3>Credit / Debit Card</h3>
                        <p>Visa, Mastercard, JCB</p>
                    </div>
                    <i class="fas fa-chevron-right"></i>
                </button>
                
                <button class="payment-option" onclick="processPayment('bank')">
                    <i class="fas fa-university" style="color: #004e92;"></i>
                    <div class="info">
                        <h3>Bank Transfer</h3>
                        <p>BPI, BDO, Metrobank</p>
                    </div>
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <button class="btn" onclick="processPayment('later')">
                <i class="fas fa-clock"></i> Pay Later (Confirm Booking)
            </button>
            
            <div class="note">
                <i class="fas fa-lock"></i> Your payment information is secure. 
                <a href="my_bookings.php" style="color: #ff6b35;">View my bookings</a>
            </div>
        </div>
        
        <script>
            function processPayment(method) {
                const bookingId = <?php echo $booking_id; ?>;
                const amount = <?php echo $total_price; ?>;
                
                if(method === 'later') {
                    // Confirm booking without payment
                    if(confirm('Your booking will be confirmed but payment is pending. You will receive payment instructions via email. Continue?')) {
                        window.location.href = 'confirm_booking.php?booking_id=' + bookingId + '&pay_later=1';
                    }
                } else if(method === 'bank') {
                    // Show bank details
                    alert('Please transfer payment to:\n\nBPI: 1234-5678-90\nAccount Name: PhotoFrame Pro\nReference: BOOKING#' + bookingId + '\n\nSend proof of payment to photoframe@gmail.com');
                    window.location.href = 'confirm_booking.php?booking_id=' + bookingId + '&pay_later=1';
                } else {
                    // For GCash, Maya, Card - Show coming soon message
                    alert(method.toUpperCase() + ' payment is coming soon! For now, please use "Pay Later" to confirm your booking, and we will send you payment instructions via email.');
                    window.location.href = 'confirm_booking.php?booking_id=' + bookingId + '&pay_later=1';
                }
            }
        </script>
    </body>
    </html>
    <?php
} else {
    echo "<script>alert('Error creating booking: " . $conn->error . "'); window.location='index.php';</script>";
}
?>