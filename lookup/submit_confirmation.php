<?php

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

// Check if form data is received
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve and sanitize form data
    $event_id = intval($_POST['event_id']);
    $client_name = htmlspecialchars(trim($_POST['client_name']));
    $client_phone = htmlspecialchars(trim($_POST['client_phone']));
    $event_date = $_POST['event_date'];
    $event_venue = htmlspecialchars(trim($_POST['event_venue']));
    $event_attendees = intval($_POST['attendees']);
    $event_req = htmlspecialchars(trim($_POST['additional_requirements']));

    // Validate form data
    if (empty($client_name) || empty($client_phone) || empty($event_date) || empty($event_venue) || $event_attendees <= 0 || empty($_SESSION['id'])) {
        die("Invalid input data. Please go back and try again.");
    }

    // Fetch the event planner ID using the event_id from the events table
    $eventPlannerQuery = $conn->prepare("SELECT event_planner_id FROM events WHERE id = ?");
    $eventPlannerQuery->bind_param("i", $event_id);
    $eventPlannerQuery->execute();
    $eventPlannerResult = $eventPlannerQuery->get_result();

    // Check if an event planner ID exists for the given event_id
    if ($eventPlannerResult->num_rows > 0) {
        $eventPlanner = $eventPlannerResult->fetch_assoc();
        $planner_id = $eventPlanner['event_planner_id'];
    } else {
        die("Event not found or invalid event ID.");
    }

    // Fetch the event name using the event_id
    $eventNameQuery = $conn->prepare("SELECT event_name FROM events WHERE id = ?");
    $eventNameQuery->bind_param("i", $event_id);
    $eventNameQuery->execute();
    $eventNameResult = $eventNameQuery->get_result();

    if ($eventNameResult->num_rows > 0) {
        $event = $eventNameResult->fetch_assoc();
        $event_name = $event['event_name'];
    } else {
        $event_name = "Unknown Event"; // Fallback in case the event is not found
    }

    // Create a more detailed message for the notification
    $message = "New booking request for event: $event_name by $client_name. ";

    // Insert booking request into the bookings table
    $user_id = $_SESSION['id']; // Ensure user_id is fetched from session
    $query = "INSERT INTO bookings (event_id, planner_id, client_id, client_name, client_phone, event_date, event_venue, attendees, additional_requirements)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Preparation failed: " . $conn->error);
    }

    $stmt->bind_param("iiissssis", $event_id, $planner_id, $user_id, $client_name, $client_phone, $event_date, $event_venue, $event_attendees, $event_req);
    $stmt->execute(); // Execute the query

    // Get the booking_id of the inserted booking
    $booking_id = $stmt->insert_id; // Get the last inserted ID (i.e., the booking_id)

    // Insert into notifications table with the booking_id
    $notificationStmt = $conn->prepare("INSERT INTO notifications (event_planner_id, event_id, booking_id, message, status) VALUES (?, ?, ?, ?, ?)");
    $status = "Pending"; // Status indicating a new request
    $notificationStmt->bind_param("iiiss", $planner_id, $event_id, $booking_id, $message, $status);

    if ($notificationStmt->execute()) {
        // Success message - redirect to the notifications page
        header("Location: client_dashboard.php?status=success"); // Redirect to notifications page or another page
        exit();
    } else {
        // Error handling
        echo "Error sending notification: " . $notificationStmt->error;
    }
}

// Close the connection
$conn->close();
?>
