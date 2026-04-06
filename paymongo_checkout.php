<?php
include 'config.php';
include 'paymongo_config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = $_POST['booking_id'] ?? $_SESSION['pending_booking_id'] ?? 0;
$amount = $_POST['amount'] ?? 0;
$description = $_POST['description'] ?? 'Event Photography Booking';

if($amount <= 0) {
    header("Location: my_bookings.php?error=invalid_amount");
    exit();
}

try {
    $client = createPayMongoClient();
    
    // Create Checkout Session - This automatically supports GCash, Maya, etc.
    $checkoutSession = $client->checkoutSessions->create([
        'data' => [
            'attributes' => [
                'send_email_receipt' => true,
                'show_description' => true,
                'show_line_items' => true,
                'payment_method_types' => [
                    'gcash',      // GCash e-wallet
                    'maya',       // Maya e-wallet
                    'grab_pay',   // GrabPay
                    'card'        // Credit/Debit cards
                ],
                'line_items' => [
                    [
                        'name' => $description,
                        'description' => 'Booking #' . $booking_id,
                        'amount' => $amount * 100, // Convert to centavos
                        'currency' => 'PHP',
                        'quantity' => 1
                    ]
                ],
                'success_url' => PAYMENT_SUCCESS_URL . '?booking_id=' . $booking_id,
                'cancel_url' => PAYMENT_CANCEL_URL,
                'metadata' => [
                    'booking_id' => $booking_id,
                    'user_id' => $_SESSION['user_id']
                ]
            ]
        ]
    ]);
    
    // Get the checkout URL
    $checkout_url = $checkoutSession->attributes['checkout_url'];
    
    // Store in session
    $_SESSION['checkout_booking_id'] = $booking_id;
    
    // Redirect to PayMongo checkout page
    header("Location: " . $checkout_url);
    
} catch(Exception $e) {
    error_log("PayMongo Error: " . $e->getMessage());
    header("Location: my_bookings.php?error=payment_init_failed");
    exit();
}
?>