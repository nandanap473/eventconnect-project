<?php
session_start();

// Database connection code
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventconnect";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the session for the planner ID exists
if (!isset($_SESSION['event_planner_id'])) {
    die("Planner ID is not set in session. Please login first.");
}

// Check if booking_id is provided in the URL
if (!isset($_GET['booking_id'])) {
    die("No booking ID provided.");
}

$booking_id = $_GET['booking_id'];

// Check if a bill already exists for this booking
$billQuery = "SELECT id, payment_status FROM bills WHERE booking_id = ?";
$stmt = $conn->prepare($billQuery);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$billResult = $stmt->get_result();
$billExists = $billResult->fetch_assoc();
$stmt->close();

// Fetch booking details
$query = "SELECT e.event_name, b.event_date, b.event_venue, b.attendees, b.additional_requirements
          FROM bookings b
          JOIN events e ON b.event_id = e.id
          WHERE b.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();
$stmt->close();

if (!$booking) {
    die("No booking found for the given ID.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $billExists ? 'View Bill' : 'Generate Bill'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Basic styling */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .bill-header, .bill-summary {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .bill-header {
            border-bottom: 2px solid #007BFF;
        }
        .bill-header p, .bill-summary p {
            margin: 5px 0;
        }
        .bill-details {
            padding: 20px;
            background-color: #f0f8ff;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .bill-details p {
            margin: 10px 0;
            display: flex;
            justify-content: space-between;
        }
        .total-amount {
            font-weight: bold;
            color: #007BFF;
            font-size: 22px;
            text-align: right;
        }
        .button-container {
            text-align: center;
        }
        button, .back-button {
            background-color: #007BFF;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
        }
        button:hover, .back-button:hover {
            background-color: #0056b3;
        }
        .back-button {
            background-color: #6c757d;
            margin-top: 20px;
        }
        .back-button:hover {
            background-color: #5a6268;
        }
        .icon {
            color: #007BFF;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Bill Header Section -->
        <div class="bill-header">
            <h2><i class="fas fa-receipt icon"></i>Event Billing Details</h2>
            <p><strong>Event Name:</strong> <?php echo $booking['event_name']; ?></p>
            <p><strong>Date:</strong> <?php echo $booking['event_date']; ?></p>
            <p><strong>Venue:</strong> <?php echo $booking['event_venue']; ?></p>
            <p><strong>Number of Attendees:</strong> <?php echo $booking['attendees']; ?></p>
            <p><strong>Additional Requirements:</strong> <?php echo $booking['additional_requirements'] ?: 'None'; ?></p>
        </div>

        <!-- Payment Status Section -->
        <div class="bill-summary" id="payment-status">
            <h3>Payment Status: 
                <?php echo $billExists['payment_status'] === 'Paid' ? '<span style="color: green;">Paid</span>' : '<span style="color: red;">Pending</span>'; ?>
            </h3>
        </div>

        <?php if ($billExists): ?>
            <!-- Display Bill Details -->
            <div class="bill-details">
                <h3>Breakdown of Charges</h3>
                <?php
                // Fetch the bill details
                $billDetailsQuery = "SELECT base_amount, per_attendee_amount, additional_amount FROM bills WHERE id = ?";
                $stmt = $conn->prepare($billDetailsQuery);
                $stmt->bind_param("i", $billExists['id']);
                $stmt->execute();
                $billDetailsResult = $stmt->get_result();
                $billDetails = $billDetailsResult->fetch_assoc();
                $stmt->close();

                if ($billDetails):
                ?>
                    <p><span>Base Amount:</span> <strong>₹<?php echo number_format($billDetails['base_amount'], 2); ?></strong></p>
                    <p><span>Amount Per Attendee:</span> <strong>₹<?php echo number_format($billDetails['per_attendee_amount'], 2); ?></strong></p>
                    <p><span>Total Attendee Charge:</span> 
                        <strong>₹<?php echo number_format($billDetails['per_attendee_amount'] * $booking['attendees'], 2); ?></strong>
                    </p>
                    <p><span>Additional Amount:</span> <strong>₹<?php echo number_format($billDetails['additional_amount'], 2); ?></strong></p>
                    <hr>
                    <p class="total-amount">Total Amount Due: ₹<?php
                        $totalAmount = $billDetails['base_amount'] + ($billDetails['per_attendee_amount'] * $booking['attendees']) + $billDetails['additional_amount'];
                        echo number_format($totalAmount, 2);
                    ?></p>
                    <p class="total-amount" style="font-size: 14px; color: #555;">(Inclusive of all taxes)</p>
                    
                <?php else: ?>
                    <p>Bill details could not be retrieved.</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- Bill Generation Form -->
            <div class="bill-details">
                <h3>Generate Bill</h3>
                <form action="http://localhost/eventconnect/lookup/save_bill.php" method="POST">
                    <div class="form-group">
                        <label for="base_amount">Base Amount:</label>
                        <input type="number" id="base_amount" name="base_amount" required>
                    </div>
                    <div class="form-group">
                        <label for="per_attendee_amount">Amount Per Attendee:</label>
                        <input type="number" id="per_attendee_amount" name="per_attendee_amount" required>
                    </div>
                    <div class="form-group">
                        <label for="additional_amount">Additional Amount:</label>
                        <input type="number" id="additional_amount" name="additional_amount">
                    </div>
                    <input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
                    <button type="submit" name="generate_bill">Generate Bill</button>
                </form>
            </div>
        <?php endif; ?>

        <!-- Back Button -->
        <div class="button-container">
            <a href="event_planner_dashboard.php" class="back-button"><i class="fas fa-arrow-left icon"></i>Back to Dashboard</a>
        </div>
    </div>

    <!-- JavaScript for AJAX -->
    <script>
        function updatePaymentStatus() {
            var bookingId = <?php echo $booking_id; ?>; // Ensure the booking ID is passed
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_payment_status.php?booking_id=" + bookingId, true);
            xhr.onreadystatechange = function() {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("payment-status").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }

        // Call this function to update the payment status section dynamically
        updatePaymentStatus();
    </script>
</body>
</html>
