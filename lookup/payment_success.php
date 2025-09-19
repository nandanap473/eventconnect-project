<?php
session_start();

// Include Razorpay PHP SDK
require 'vendor/autoload.php';

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventconnect";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Razorpay API credentials
$apiKey = "rzp_test_iT3UeADTzW1cYK";  // Replace with your Razorpay Key ID
$apiSecret = "ICsM1BbfjECMvJHfw0ZrvxYz"; // Replace with your Razorpay Key Secret

$api = new Razorpay\Api\Api($apiKey, $apiSecret);

// Razorpay details returned in the query string
$payment_id = $_GET['payment_id'];
$order_id = $_GET['order_id'];
$signature = $_GET['signature'];

// Debugging: Check if bill_id is passed correctly
if (isset($_GET['bill_id'])) {
    $bill_id = $_GET['bill_id'];
    $_SESSION['bill_id'] = $bill_id;  // Store in session for future reference
} elseif (isset($_SESSION['bill_id'])) {
    $bill_id = $_SESSION['bill_id']; // Retrieve from session if not passed in the URL
} else {
    echo "<h2>Error: Bill ID Missing</h2>";
    exit;  // Exit if no bill_id found
}

// Verify the payment signature
try {
    // Fetch the payment details from Razorpay API
    $payment = $api->payment->fetch($payment_id);

    // Check if the payment is successful
    if ($payment->status == 'captured') {

        // Fetch total amount from bills table using bill_id
        $query = "SELECT b.*, e.event_name, bk.client_name
                  FROM bills b
                  JOIN bookings bk ON b.booking_id = bk.id
                  JOIN events e ON bk.event_id = e.id
                  WHERE b.id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $bill_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $bill = $result->fetch_assoc();
        $stmt->close();

        if ($bill) {
            // Store payment details in the 'payments' table
            $insertQuery = "INSERT INTO payments (bill_id, payment_id, order_id, amount, payment_status) 
                            VALUES (?, ?, ?, ?, ?)";
            $insertStmt = $conn->prepare($insertQuery);
            $payment_status = 'success'; // Payment successful status
            $insertStmt->bind_param("issds", $bill_id, $payment_id, $order_id, $bill['total_amount'], $payment_status);
            $insertStmt->execute();
            $insertStmt->close();

            // Optionally, update the 'bills' table with payment status
            $updateBillQuery = "UPDATE bills SET payment_status = 'paid' WHERE id = ?";
            $updateBillStmt = $conn->prepare($updateBillQuery);
            $updateBillStmt->bind_param("i", $bill_id);
            $updateBillStmt->execute();
            $updateBillStmt->close();

            // Redirect to a success page or show a confirmation message
            echo "<h2>Payment Successful</h2>";
            echo "<p>Your payment of ₹" . number_format($bill['total_amount'], 2) . " has been successfully processed.</p>";
            echo "<a href='client_dashboard.php' class='btn'>Back to Dashboard</a>";
            echo '<a href="generate_invoice.php?bill_id=' . $bill['id'] . '" class="btn">Download Invoice</a>';

        } else {
            echo "<h2>Bill Not Found</h2>";
        }
    } else {
        echo "<h2>Payment Failed</h2>";
        echo "<p>There was an issue with your payment. Please try again.</p>";
    }
} catch (Exception $e) {
    echo "<h2>Error</h2>";
    echo "<p>Something went wrong. Please try again later.</p>";
    echo "<p>" . $e->getMessage() . "</p>";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 40px;
        }
        h2 {
            color: #28a745;
            font-size: 28px;
            text-align: center;
        }
        .btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            max-width: 200px;
            margin: 20px auto;
        }
        .btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <!-- The content is echoed directly from PHP -->
</body>
</html>
