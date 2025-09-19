<?php
// Start the session to store order ID and other data
session_start();

// Include the Razorpay PHP SDK (make sure path is correct)
require 'vendor/autoload.php';

// Define your Razorpay API credentials
$apiKey = "rzp_test_iT3UeADTzW1cYK";  // Replace with your Razorpay Key ID
$apiSecret = "ICsM1BbfjECMvJHfw0ZrvxYz"; // Replace with your Razorpay Key Secret

// Initialize the Razorpay API client
$api = new Razorpay\Api\Api($apiKey, $apiSecret);

if (isset($_GET['bill_id'])) {
    $bill_id = $_GET['bill_id'];
    $_SESSION['bill_id'] = $bill_id; // Store bill_id in session for later use
} else {
    // If no bill_id is passed, handle the error (maybe redirect to another page)
    echo "Bill ID not found!";
    exit;
}

// Ensure the booking or service price is retrieved and set as `$amount` in paise
$amount = 1000; // Example: 1000 paise equals INR 10. Adjust accordingly.
$currency = 'INR';
$receipt = 'order_receipt_' . uniqid(); // A unique order identifier

// Create an order in Razorpay
try {
    $order = $api->order->create([
        'receipt' => $receipt,
        'amount' => $amount, // Amount in paise
        'currency' => $currency,
    ]);
    
    // Store order_id in session to validate it upon payment success
    $_SESSION['razorpay_order_id'] = $order['id'];

} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout with Razorpay</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <script>
        window.onload = function() {
            payNow(); // Automatically open the Razorpay payment gateway on page load
        };

        function payNow() {
            var options = {
                "key": "<?php echo $apiKey; ?>", // Your Razorpay Key ID
                "amount": "<?php echo $amount; ?>", // Amount in paise
                "currency": "<?php echo $currency; ?>",
                "name": "EventConnect",
                "description": "Payment for Booking",
                "order_id": "<?php echo $order['id']; ?>",
                "handler": function (response) {
                    // Redirect to a confirmation or success page
                    window.location.href = "payment_success.php?payment_id=" + response.razorpay_payment_id + "&order_id=" + response.razorpay_order_id + "&signature=" + response.razorpay_signature;
                },
                "prefill": {
                    "name": "<?php echo isset($_SESSION['client_name']) ? $_SESSION['client_name'] : ''; ?>", // Optional: Prefill customer details
                    "email": "<?php echo isset($_SESSION['client_email']) ? $_SESSION['client_email'] : ''; ?>"
                },
                "theme": {
                    "color": "#528FF0" // Custom color
                }
            };
            var rzp = new Razorpay(options);
            rzp.open();
        }
    </script>
</body>
</html>
