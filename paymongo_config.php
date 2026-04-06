<?php
// PayMongo Configuration
require_once 'vendor/autoload.php';

// Use your actual PayMongo API keys from your dashboard
// Test mode keys (sandbox) - Get from https://dashboard.paymongo.com/
define('PAYMONGO_SECRET_KEY', 'sk_test_your_secret_key_here');
define('PAYMONGO_PUBLIC_KEY', 'pk_test_your_public_key_here');
define('PAYMONGO_WEBHOOK_SECRET', 'whsk_your_webhook_secret_here');

// Success and cancel URLs
define('PAYMENT_SUCCESS_URL', 'http://localhost/gwapoko/payment_success.php');
define('PAYMENT_CANCEL_URL', 'http://localhost/gwapoko/payment_cancel.php');

function createPayMongoClient() {
    return new \Paymongo\PaymongoClient(PAYMONGO_SECRET_KEY);
}
?>