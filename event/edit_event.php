<?php
// edit_event.php
include 'db.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id'], $data['budget_range'], $data['location'])) {
    $id = (int)$data['id'];
    $budget_range = $data['budget_range'];
    $location = $data['location'];

    $stmt = $pdo->prepare("UPDATE events SET budget_range = ?, location = ? WHERE id = ?");
    if ($stmt->execute([$budget_range, $location, $id])) {
        echo json_encode(["message" => "Event updated successfully!"]);
    } else {
        echo json_encode(["message" => "Failed to update event."]);
    }
} else {
    echo json_encode(["message" => "Invalid input."]);
}
?>
