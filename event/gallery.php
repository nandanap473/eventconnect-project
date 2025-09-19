<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['event_planner_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized access']);
    exit;
}

$event_planner_id = $_SESSION['event_planner_id'];

// Database connection
$db = new mysqli('localhost', 'root', '', 'eventconnect');
if ($db->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $db->connect_error]);
    exit;
}

// Fetch photos for the logged-in event planner
$stmt = $db->prepare("SELECT id, filename, description, upload_time FROM photos WHERE event_planner_id = ?");
$stmt->bind_param("i", $event_planner_id);
$stmt->execute();
$result = $stmt->get_result();

$photos = [];
while ($row = $result->fetch_assoc()) {
    $photos[] = $row;
}

echo json_encode(['status' => 'success', 'photos' => $photos]);

$stmt->close();
$db->close();
?>
