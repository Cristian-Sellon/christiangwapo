<?php
include 'config.php';
include 'paymongo_config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$client_key = $_GET['client_key'] ?? '';
$amount = $_GET['amount'] ?? 0;
$booking_id = $_SESSION['payment_booking_id'] ?? 0;

if(empty($client_key) || $amount <= 0) {
    header("Location: my_bookings.php?error=invalid_payment");
    exit();
}

// Get payment intent ID from client key
$payment_intent_id = explode('_client', $client_key)[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay for Your Booking - PhotoFrame Pro</title>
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
            box-shadow: 0 25px 45px rgba(0,0,0,0.2);
            overflow: hidden;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .payment-header {
            background: linear-gradient(135deg, #ff6b35, #ffaa00);
            padding: 30px;
            text-align: center;
            color: white;
        }

        .payment-header i {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .payment-header h2 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .payment-body {
            padding: 30px;
        }

        .amount-display {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 25px;
        }

        .amount-display .label {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .amount-display .value {
            font-size: 36px;
            font-weight: bold;
            color: #ff6b35;
        }

        .payment-methods {
            margin-bottom: 25px;
        }

        .payment-methods h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .method-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .method-option:hover {
            border-color: #ff6b35;
            background: #fff5f0;
        }

        .method-option.selected {
            border-color: #ff6b35;
            background: #fff5f0;
        }

        .method-option input {
            margin-right: 15px;
            width: 20px;
            height: 20px;
            accent-color: #ff6b35;
        }

        .method-option .method-icon {
            font-size: 30px;
            margin-right: 15px;
        }

        .method-option .method-name {
            flex: 1;
            font-weight: 500;
        }

        .pay-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #ff6b35, #ffaa00);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .pay-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255,107,53,0.3);
        }

        .pay-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .loading {
            display: none;
            text-align: center;
            margin-top: 15px;
        }

        .loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link a:hover {
            color: #ff6b35;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-header">
            <i class="fas fa-credit-card"></i>
            <h2>Complete Your Payment</h2>
            <p>Secure payment powered by PayMongo</p>
        </div>

        <div class="payment-body">
            <div class="amount-display">
                <div class="label">Total Amount to Pay</div>
                <div class="value">₱<?php echo number_format($amount, 2); ?></div>
            </div>

            <div class="payment-methods">
                <h3>Select Payment Method</h3>
                <div class="method-option" onclick="selectMethod('card')">
                    <input type="radio" name="payment_method" value="card" id="card_radio">
                    <i class="fab fa-cc-visa method-icon"></i>
                    <span class="method-name">Credit / Debit Card</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
                <div class="method-option" onclick="selectMethod('gcash')">
                    <input type="radio" name="payment_method" value="gcash" id="gcash_radio">
                    <i class="fas fa-mobile-alt method-icon"></i>
                    <span class="method-name">GCash</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
                <div class="method-option" onclick="selectMethod('maya')">
                    <input type="radio" name="payment_method" value="maya" id="maya_radio">
                    <i class="fas fa-wallet method-icon"></i>
                    <span class="method-name">Maya</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
                <div class="method-option" onclick="selectMethod('grab_pay')">
                    <input type="radio" name="payment_method" value="grab_pay" id="grab_radio">
                    <i class="fas fa-shopping-bag method-icon"></i>
                    <span class="method-name">GrabPay</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>

            <div id="errorMsg" class="error-message"></div>

            <button class="pay-btn" id="payBtn" onclick="processPayment()">
                <i class="fas fa-lock"></i> Pay Now
            </button>

            <div class="loading" id="loading">
                <i class="fas fa-spinner"></i> Processing payment...
            </div>

            <div class="back-link">
                <a href="my_bookings.php"><i class="fas fa-arrow-left"></i> Cancel and go back</a>
            </div>
        </div>
    </div>

    <script>
        let selectedMethod = null;
        const paymentIntentId = '<?php echo $payment_intent_id; ?>';
        const clientKey = '<?php echo $client_key; ?>';
        const publicKey = '<?php echo PAYMONGO_PUBLIC_KEY; ?>';

        function selectMethod(method) {
            selectedMethod = method;
            document.querySelectorAll('.method-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            document.querySelector(`.method-option:has(input[value="${method}"])`).classList.add('selected');
            
            document.getElementById(`${method}_radio`).checked = true;
            
            // Clear any previous error
            document.getElementById('errorMsg').style.display = 'none';
        }

        async function processPayment() {
            if (!selectedMethod) {
                showError('Please select a payment method');
                return;
            }

            const payBtn = document.getElementById('payBtn');
            const loading = document.getElementById('loading');
            
            payBtn.disabled = true;
            loading.style.display = 'block';

            try {
                // First, create a payment method
                const paymentMethod = await createPaymentMethod();
                
                // Then attach to payment intent
                const result = await attachPaymentMethod(paymentMethod.id);
                
                if (result.status === 'awaiting_next_action' && result.next_action?.redirect?.url) {
                    // Redirect to payment authentication page
                    window.location.href = result.next_action.redirect.url;
                } else if (result.status === 'succeeded') {
                    // Payment successful
                    window.location.href = 'payment_success.php?payment_intent_id=' + paymentIntentId;
                } else {
                    showError('Payment failed. Please try again.');
                    payBtn.disabled = false;
                    loading.style.display = 'none';
                }
            } catch (error) {
                console.error('Payment error:', error);
                showError(error.message || 'Payment processing failed. Please try again.');
                payBtn.disabled = false;
                loading.style.display = 'none';
            }
        }

        async function createPaymentMethod() {
            const billing = {
                name: '<?php echo addslashes($_SESSION['user_name'] ?? 'Customer'); ?>',
                email: '<?php echo addslashes($_SESSION['user_email'] ?? ''); ?>'
            };

            const response = await fetch('create_payment_method.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    type: selectedMethod,
                    billing: billing
                })
            });

            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.error || 'Failed to create payment method');
            }
            
            return data;
        }

        async function attachPaymentMethod(paymentMethodId) {
            const response = await fetch('attach_payment_method.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    payment_intent_id: paymentIntentId,
                    payment_method_id: paymentMethodId,
                    client_key: clientKey
                })
            });

            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.error || 'Failed to attach payment method');
            }
            
            return data;
        }

        function showError(message) {
            const errorDiv = document.getElementById('errorMsg');
            errorDiv.textContent = message;
            errorDiv.style.display = 'block';
            setTimeout(() => {
                errorDiv.style.display = 'none';
            }, 5000);
        }
    </script>
</body>
</html>