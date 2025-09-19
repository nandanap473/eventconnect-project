<?php
// Start the session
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

// Check if booking_id and bill data are provided
if (!isset($_POST['booking_id'], $_POST['base_amount'], $_POST['per_attendee_amount'], $_POST['additional_amount'])) {
    die("Incomplete data received.");
}

$booking_id = $_POST['booking_id'];
$base_amount = $_POST['base_amount'];
$per_attendee_amount = $_POST['per_attendee_amount'];
$additional_amount = $_POST['additional_amount'];

// Fetch booking and client details to store in the bill
$query = "SELECT b.client_id, e.event_name, b.attendees
          FROM bookings b
          JOIN events e ON b.event_id = e.id
          WHERE b.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();

if (!$booking) {
    die("No booking found for the given ID.");
}

// Calculate the total amount
$attendees = $booking['attendees'];
$total_amount = $base_amount + ($per_attendee_amount * $attendees) + $additional_amount;

// Insert the bill details into the 'bills' table
$insertBillQuery = "INSERT INTO bills (booking_id, base_amount, per_attendee_amount, additional_amount, total_amount, generated_at)
                    VALUES (?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($insertBillQuery);
$stmt->bind_param("idddd", $booking_id, $base_amount, $per_attendee_amount, $additional_amount, $total_amount);
$stmt->execute();
$bill_id = $stmt->insert_id;

if ($stmt->affected_rows > 0) {
    // Bill inserted successfully
    // Notify the client (send them the bill notification)
    $client_id = $booking['client_id'];
    $notificationMessage = "A new bill has been generated for your event: " . $booking['event_name'] . ". Total: $" . number_format($total_amount, 2);
    
    // Insert the notification for the client
    $insertNotificationQuery = "INSERT INTO user_notifications (user_id, message, status, created_at) 
                               VALUES (?, ?, 'unread', NOW())";
    $stmt = $conn->prepare($insertNotificationQuery);
    $stmt->bind_param("is", $client_id, $notificationMessage);
    $stmt->execute();
    
    // Optionally: Directly provide a link to the generated bill for the client
    header("Location: view_bill.php?bill_id=" . $bill_id);
    exit;
} else {
    echo "Error saving bill. Please try again.";
}

$stmt->close();
$conn->close();
?>
