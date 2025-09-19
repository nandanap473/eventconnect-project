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

// Check if booking_id is passed in the URL
if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];

    // Fetch booking details
    $fetchBookingQuery = "
        SELECT b.id, e.event_name, b.event_date, b.event_venue, b.attendees, b.client_name, c.email, b.client_phone,b.client_id
        FROM bookings b
        JOIN events e ON b.event_id = e.id
        JOIN users c ON b.client_id = c.id
        WHERE b.id = ?
    ";
    $stmt = $conn->prepare($fetchBookingQuery);
    $stmt->bind_param("i", $booking_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode([
            'success' => true,
            'event_name' => $row['event_name'],
            'event_date' => date("F j, Y, g:i a", strtotime($row['event_date'])),
            'venue' => $row['event_venue'],
            'attendees' => $row['attendees'],
            'client_name' => $row['client_name'],
            'client_email' => $row['email'],
            'client_phone' => $row['client_phone']
        ]);
    } else {
        echo json_encode(['success' => false]);
    }

    $stmt->close();
}
?>
