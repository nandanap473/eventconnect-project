<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventconnect";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);
// Assuming you have a valid database connection already
if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];

    $query = "SELECT payment_status FROM bills WHERE booking_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $payment_status = $result->fetch_assoc();

    if ($payment_status) {
        echo '<h3>Payment Status: ' . ($payment_status['payment_status'] === 'Paid' ? '<span style="color: green;">Paid</span>' : '<span style="color: red;">Pending</span>') . '</h3>';
    } else {
        echo '<h3>Payment Status: Unknown</h3>';
    }
}
?>
