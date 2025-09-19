<?php
session_start();
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventconnect";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the bill_id is set in the URL
if (isset($_GET['bill_id'])) {
    $bill_id = $_GET['bill_id'];

    // Fetch bill details and payment status
    $query = "SELECT b.*, e.event_name, bk.client_name, b.payment_status
              FROM bills b
              JOIN bookings bk ON b.booking_id = bk.id
              JOIN events e ON bk.event_id = e.id
              JOIN users u ON bk.client_id = u.id
              WHERE b.id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $bill_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $bill = $result->fetch_assoc();

    $stmt->close();
    $conn->close();
} else {
    $bill = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bill Details</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        h2 {
            text-align: center;
            color: #007bff;
            font-size: 28px;
            margin-bottom: 20px;
        }
        .bill-details {
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr 2fr; /* Two columns for label-value alignment */
            grid-gap: 10px;
        }
        .bill-details p {
            font-size: 16px;
            line-height: 1.6;
        }
        .bill-details p strong {
            color: #555;
            display: inline-block;
        }
        .highlight-amount {
            font-size: 26px;
            color: #28a745;
            font-weight: bold;
            text-align: center;
            width: 100%;
            margin-top: 30px;
        }
        .footer-note {
            text-align: center;
            margin-top: 15px;
            color: #888;
            font-size: 14px;
        }
        .back-home-btn, .pay-btn, .view-invoice-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding: 8px 18px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            transition: background-color 0.3s ease;
            width: auto;
            max-width: 200px;
            margin: 10px auto;
        }
        .back-home-btn:hover, .pay-btn:hover, .view-invoice-btn:hover {
            background-color: #0056b3;
        }

        /* Pay Now Button Style */
        .pay-btn {
            background-color: #28a745; /* Green color */
            font-size: 14px;
            padding: 8px 16px;
            width: auto;
            max-width: 200px;
            margin: 20px auto;
        }

        .pay-btn:hover {
            background-color: #218838; /* Darker green */
        }

        /* Disabled Pay Now Button */
        .pay-btn:disabled {
            background-color: #ddd;
            cursor: not-allowed;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .bill-details {
                grid-template-columns: 1fr; /* Stack label-value pairs vertically on smaller screens */
            }
            h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($bill): ?>
            <h2>Bill Details</h2>
            <div class="bill-details">
                <p><strong>Event Name:</strong> <?php echo htmlspecialchars($bill['event_name']); ?></p>
                <p><strong>Client Name:</strong> <?php echo htmlspecialchars($bill['client_name']); ?></p>
                <p><strong>Base Amount:</strong> ₹<?php echo number_format($bill['base_amount'], 2); ?></p>
                <p><strong>Amount per Attendee:</strong> ₹<?php echo number_format($bill['per_attendee_amount'], 2); ?></p>
                <p><strong>Additional Requirements:</strong> ₹<?php echo number_format($bill['additional_amount'], 2); ?></p>
            </div>
            <p class="highlight-amount">Total Amount: ₹<?php echo number_format($bill['total_amount'], 2); ?></p>
            <p class="footer-note">* All amounts are inclusive of taxes.</p>

            <!-- Display Payment Status -->
            <p><strong>Payment Status:</strong> 
                <?php 
                    if ($bill['payment_status'] == 'paid') {
                        echo '<span style="color: #28a745;">Paid</span>';
                    } else {
                        echo '<span style="color: #dc3545;">Unpaid</span>';
                    }
                ?>
            </p>

            <div class="button-group">
                <a href="client_dashboard.php" class="back-home-btn">Back to Home</a>
                <?php if ($bill['payment_status'] == 'paid'): ?>
                    <!-- Show View Invoice Button if Paid -->
                    <a href="generate_invoice.php?bill_id=<?php echo $bill['id']; ?>" class="view-invoice-btn">View Invoice</a>
                <?php else: ?>
                    <!-- Enable Pay Now Button if Not Paid -->
                    <a href="pay.php?bill_id=<?php echo $bill['id']; ?>" class="pay-btn">Pay Now</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p>No bill found for this ID.</p>
        <?php endif; ?>
    </div>
</body>
</html>
