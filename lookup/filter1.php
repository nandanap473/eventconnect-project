<?php
session_start(); // Start the session

// Database connection
$host = 'localhost';
$db = 'eventconnect';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Retrieve form data
$event_type = $_GET['event_type'] ?? '';
$budget_range = $_GET['budget_range'] ?? '';
$location = $_GET['location'] ?? '';

// Build the query
$query = "SELECT event_planners.id AS event_planner_id, event_planners.company_name, event_planners.email,event_planners.profile_image, events.event_name 
          FROM event_planners 
          JOIN events ON event_planners.id = events.event_planner_id
          WHERE 1=1"; // Always true, so we can append more conditions dynamically

$params = [];

// Add conditions dynamically based on filters
if (!empty($event_type)) {
    $query .= " AND events.event_name = :event_type";
    $params[':event_type'] = $event_type;
}

if (!empty($budget_range)) {
    list($min_budget, $max_budget) = explode('-', $budget_range);
    $query .= " AND events.budget BETWEEN :min_budget AND :max_budget";
    $params[':min_budget'] = (int)$min_budget; 
    $params[':max_budget'] = (int)$max_budget;
}

if (!empty($location)) {
    $query .= " AND events.location = :location";
    $params[':location'] = $location;
}

// Execute the query with error handling
try {
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Store results in session
    $_SESSION['filtered_results'] = $results;

    // Redirect to index.php without passing results in URL
    header("Location: index.php");
    exit;
} catch (PDOException $e) {
    die("Query failed: " . $e->getMessage());
}
?>
