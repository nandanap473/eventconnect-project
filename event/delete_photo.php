<?php
session_start();
header('Content-Type: application/json');

// Check if the user is logged in
if (!isset($_SESSION['event_planner_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access.']);
    exit;
}

// Retrieve and decode JSON data
$data = json_decode(file_get_contents('php://input'), true);

// Debugging: Log incoming data
error_log("Delete request received: " . print_r($data, true));

// Validate the input
if (isset($data['id'])) {
    $photoId = $data['id'];
    $event_planner_id = $_SESSION['event_planner_id']; 

    // Database connection
    $db = new mysqli('localhost', 'root', '', 'eventconnect');
    if ($db->connect_error) {
        echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $db->connect_error]);
        exit;
    }

    // Delete query
    $stmt = $db->prepare("DELETE FROM photos WHERE id = ? AND event_planner_id = ?");
    $stmt->bind_param("ii", $photoId, $event_planner_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo json_encode(['status' => 'success', 'message' => 'Photo deleted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Photo not found or could not be deleted.']);
    }

    $stmt->close();
    $db->close();
} else {
    error_log("Invalid request - ID missing.");
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
