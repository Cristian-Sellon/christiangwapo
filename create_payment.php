<?php
include 'config.php';
include 'paymongo_config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get booking details from session or POST
$booking_id = $_POST['booking_id'] ?? $_SESSION['pending_booking_id'] ?? 0;
$amount = $_POST['amount'] ?? 0;
$description = $_POST['description'] ?? 'Event Photography Booking';

if($amount <= 0) {
    header("Location: my_bookings.php?error=invalid_amount");
    exit();
}

try {
    $client = createPayMongoClient();
    
    // Create Payment Intent
    $paymentIntent = $client->paymentIntents->create([
        'amount' => $amount * 100, // Convert to centavos
        'currency' => 'PHP',
        'payment_method_allowed' => ['card', 'gcash', 'maya'],
        'description' => $description,
        'statement_descriptor' => 'PhotoFrame Pro',
        'metadata' => [
            'booking_id' => $booking_id,
            'user_id' => $_SESSION['user_id']
        ]
    ]);
    
    // Store payment intent ID in session
    $_SESSION['payment_intent_id'] = $paymentIntent->id;
    $_SESSION['payment_booking_id'] = $booking_id;
    
    // Return the client key for frontend
    $client_key = $paymentIntent->attributes['client_key'];
    
    // Redirect to payment page
    header("Location: payment_page.php?client_key=" . urlencode($client_key) . "&amount=" . $amount);
    
} catch(Exception $e) {
    error_log("PayMongo Error: " . $e->getMessage());
    header("Location: my_bookings.php?error=payment_init_failed");
    exit();
}
?>