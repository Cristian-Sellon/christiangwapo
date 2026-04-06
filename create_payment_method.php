<?php
include 'config.php';
include 'paymongo_config.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$payment_type = $input['type'] ?? 'card';
$billing = $input['billing'] ?? [];

try {
    $client = createPayMongoClient();
    
    // Map payment method types
    $payment_method_types = [
        'card' => 'card',
        'gcash' => 'gcash',
        'maya' => 'maya',
        'grab_pay' => 'grab_pay'
    ];
    
    $method_type = $payment_method_types[$payment_type] ?? 'card';
    
    $paymentMethod = $client->paymentMethods->create([
        'type' => $method_type,
        'billing' => [
            'name' => $billing['name'] ?? '',
            'email' => $billing['email'] ?? ''
        ]
    ]);
    
    echo json_encode([
        'id' => $paymentMethod->id,
        'type' => $paymentMethod->type
    ]);
    
} catch(Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>