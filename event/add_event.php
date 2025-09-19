<?php
session_start();
include 'db.php';

header('Content-Type: text/html');



if (isset($_SESSION['event_planner_id'])) {
    $event_planner_id = $_SESSION['event_planner_id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST['event_name'], $_POST['budget_range'], $_POST['location']) &&
            !empty($_POST['event_name']) && !empty($_POST['budget_range']) && !empty($_POST['location']) && is_array($_POST['location'])) {
    
            $event_name = htmlspecialchars($_POST['event_name']);
            $budget_range = htmlspecialchars($_POST['budget_range']);
            $locations =  array_filter($_POST['location'], fn($loc) => !empty($loc));
    
            try {
                // Test database connection
                $pdo->query("SELECT 1");
    
                // Begin transaction
                $pdo->beginTransaction();
    
                // Insert event data
                $stmt = $pdo->prepare("INSERT INTO events (event_name, budget_range, event_planner_id) VALUES (?, ?, ?)");
                if ($stmt->execute([$event_name, $budget_range, $event_planner_id])) {
                    $event_id = $pdo->lastInsertId();
                } else {
                    throw new Exception("Failed to prepare event insert statement.");
                }
    
                // Insert locations
                $stmtLocation = $pdo->prepare("INSERT INTO event_locations (event_id, location) VALUES (?, ?)");
                foreach ($locations as $location) {
                    $stmtLocation->execute([$event_id, htmlspecialchars($location)]);
                }
    
                // Commit transaction
                $pdo->commit();
    
                // Set success message
                $_SESSION['message'] = ["type" => "success", "text" => "Event added successfully!"];
            } catch (Exception $e) {
                $pdo->rollBack();
                $_SESSION['message'] = ["type" => "error", "text" => "An error occurred. Please try again later."];
                error_log("Error: " . $e->getMessage(), 3, 'errors.log');
            }
        } else {
            $_SESSION['message'] = ["type" => "error", "text" => "Invalid input. Please provide all required fields."];
        }
    }
}
header("Location: home.php");
exit();
?>
               
             