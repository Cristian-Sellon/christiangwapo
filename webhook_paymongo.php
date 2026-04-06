<?php
include 'config.php';
include 'paymongo_config.php';

// Get the raw payload
$payload = file_get_contents('php://input');
$signature_header = $_SERVER['HTTP_PAYMONGO_SIGNATURE'] ?? '';

// Verify webhook signature
try {
    $client = createPayMongoClient();
    $event = $client->webhooks->constructEvent([
        'payload' => $payload,
        'signature_header' => $signature_header,
        'webhook_secret_key' => PAYMONGO_WEBHOOK_SECRET
    ]);
    
    $event_data = json_decode($payload, true);
    $event_type = $event_data['data']['attributes']['type'] ?? '';
    
    if($event_type === 'payment.paid') {
        // Get payment details
        $payment = $event_data['data']['attributes']['data'];
        $metadata = $payment['attributes']['metadata'] ?? [];
        $booking_id = $metadata['booking_id'] ?? 0;
        
        if($booking_id) {
            // Update booking status
            $conn->query("UPDATE bookings SET payment_status='paid', status='confirmed' WHERE id=$booking_id");
            
            // Log successful payment
            error_log("Payment successful for booking #$booking_id");
        }
    } elseif($event_type === 'payment.failed') {
        $payment = $event_data['data']['attributes']['data'];
        $metadata = $payment['attributes']['metadata'] ?? [];
        $booking_id = $metadata['booking_id'] ?? 0;
        
        if($booking_id) {
            $conn->query("UPDATE bookings SET payment_status='failed' WHERE id=$booking_id");
            error_log("Payment failed for booking #$booking_id");
        }
    }
    
    // Return 200 OK
    http_response_code(200);
    echo "Webhook received";
    
} catch(Exception $e) {
    error_log("Webhook error: " . $e->getMessage());
    http_response_code(400);
    echo "Invalid signature";
}
?>