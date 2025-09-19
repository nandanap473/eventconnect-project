<?php
// Start the session
session_start();

// Database connection code (adjust credentials accordingly)
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventconnect";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the session for the planner ID exists
if (!isset($_SESSION['event_planner_id'])) {
    die("Planner ID is not set in session. Please login first.");
}

// Get the planner ID from the session
$planner_id = $_SESSION['event_planner_id'];

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the values from the form
    $notification_id = $_POST['notification_id'];
    $booking_id = $_POST['booking_id'];
    $response = $_POST['response'];  // Accept or Reject

    // Prepare the update query for the notification
    $status = ($response === 'Accept') ? 'Accepted' : 'Rejected';
    $updateQuery = "UPDATE notifications SET status = ? WHERE id = ? AND event_planner_id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("sii", $status, $notification_id, $planner_id);
    $stmt->execute();

    // Check if the notification status was updated successfully
    if ($stmt->affected_rows > 0) {
        // Update the booking table status
        $bookingStatus = ($response === 'Accept') ? 'Confirmed' : 'Rejected';
        $bookingUpdateQuery = "UPDATE bookings SET status = ? WHERE id = ?";
        $bookingStmt = $conn->prepare($bookingUpdateQuery);
        $bookingStmt->bind_param("si", $bookingStatus, $booking_id);
        $bookingStmt->execute();

        // Check if the booking status update was successful
        if ($bookingStmt->affected_rows > 0) {
            // Send a notification to the client (user)
            // Get event details (example: event name, client ID)
            $eventDetailsQuery = "SELECT e.event_name, ep.company_name, b.client_id
                                  FROM bookings b
                                  JOIN events e ON b.event_id = e.id
                                  JOIN event_planners ep ON e.event_planner_id = ep.id
                                  WHERE b.id = ?";
            $eventDetailsStmt = $conn->prepare($eventDetailsQuery);
            $eventDetailsStmt->bind_param("i", $booking_id);
            $eventDetailsStmt->execute();
            $eventDetailsStmt->bind_result($event_name, $company_name, $client_id);
            $eventDetailsStmt->fetch();

            
           
            // Success message
            echo "<script>alert('Notification status and booking status updated successfully!'); window.location.href='notifications.php';</script>";
        } else {
            echo "<script>alert('Failed to update booking status. Please try again.'); window.location.href='notifications.php';</script>";
        }
    } else {
        echo "<script>alert('Failed to update notification status. Please try again.'); window.location.href='notifications.php';</script>";
    }

    // Close statements
    $stmt->close();
    $bookingStmt->close();
    $eventDetailsStmt->close();
    $userNotificationStmt->close();
}

// Close the database connection
$conn->close();
?>
