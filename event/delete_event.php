<?php
session_start();
include 'db.php';

$response = ['success' => false, 'message' => ''];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_SESSION['event_planner_id']) && !empty($_POST['event_id'])) {
        $event_id = intval($_POST['event_id']); // Ensure event_id is an integer
        $event_planner_id = $_SESSION['event_planner_id'];

        try {
            $stmt = $pdo->prepare("DELETE FROM events WHERE id = :event_id AND event_planner_id = :event_planner_id");
            $stmt->execute([
                'event_id' => $event_id,
                'event_planner_id' => $event_planner_id
            ]);

            if ($stmt->rowCount() > 0) {
                $response['success'] = true;
                $response['message'] = "Event deleted successfully!";
            } else {
                $response['message'] = "No event found with the provided ID.";
            }
        } catch (PDOException $e) {
            $response['message'] = "Database error: " . $e->getMessage();
        }
    } else {
        $response['message'] = "Invalid request. Event ID is required.";
    }
} else {
    $response['message'] = "Invalid request method.";
}

// Return message as JSON
header('Content-Type: application/json');
echo json_encode($response);
exit;
?>



