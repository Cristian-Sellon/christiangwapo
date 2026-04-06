<?php
include 'config.php';
include 'paymongo_config.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$payment_intent_id = $input['payment_intent_id'] ?? '';
$payment_method_id = $input['payment_method_id'] ?? '';
$client_key = $input['client_key'] ?? '';

if(empty($payment_intent_id) || empty($payment_method_id)) {
    echo json_encode(['error' => 'Missing required parameters']);
    exit();
}

try {
    // Use cURL to attach payment method
    $url = "https://api.paymongo.com/v1/payment_intents/{$payment_intent_id}/attach";
    
    $data = [
        'data' => [
            'attributes' => [
                'payment_method' => $payment_method_id,
                'client_key' => $client_key,
                'return_url' => PAYMENT_SUCCESS_URL
            ]
        ]
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Basic ' . base64_encode(PAYMONGO_SECRET_KEY . ':')
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if($httpCode === 200) {
        $result = json_decode($response, true);
        $paymentIntent = $result['data'] ?? [];
        
        // Update booking status in database
        $booking_id = $_SESSION['payment_booking_id'] ?? 0;
        if($booking_id) {
            $conn->query("UPDATE bookings SET payment_status='processing' WHERE id=$booking_id");
        }
        
        echo json_encode([
            'status' => $paymentIntent['attributes']['status'] ?? 'processing',
            'next_action' => $paymentIntent['attributes']['next_action'] ?? null
        ]);
    } else {
        $error = json_decode($response, true);
        echo json_encode(['error' => $error['errors'][0]['detail'] ?? 'Failed to attach payment method']);
    }
    
} catch(Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>