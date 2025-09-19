<?php
session_start();
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventconnect";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the user is logged in
if (!isset($_SESSION['id'])) {
    header('Location: signin1.php');
    exit();
}

$client_id = $_SESSION['id'];

// Fetch booking details for the logged-in user
$query = "SELECT b.id AS booking_id, b.event_id, b.event_date, b.event_venue, b.attendees, b.additional_requirements, b.status,
          e.event_name, e.budget_range, ep.company_name AS event_planner_name, b.planner_id,
          bill.id AS bill_id
          FROM bookings b
          JOIN events e ON b.event_id = e.id
          JOIN event_planners ep ON b.planner_id = ep.id
          LEFT JOIN bills bill ON b.id = bill.booking_id
          WHERE b.client_id = ?";

$stmt = $conn->prepare($query);
if ($stmt) {
    $stmt->bind_param("i", $client_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    die("Failed to prepare the statement.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #3b5998;
        }

        .booking-item {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }

        .booking-item h2 {
            margin: 0;
            font-size: 1.2em;
            color: #3b5998;
        }

        .status {
            font-weight: bold;
        }

        .status.pending {
            color: #ffcc00;
        }

        .status.accepted {
            color: #28a745;
        }

        .status.rejected {
            color: #dc3545;
        }

        .back-button {
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #3b5998;
            color: #fff;
            border: none;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            font-size: 1em;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .back-button:hover {
            background-color: #ff9900;
        }

        .view-bill-button {
            display: inline-block;
            padding: 8px 16px;
            margin-top: 10px;
            background-color: #28a745;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1em;
        }

        .view-bill-button:hover {
            background-color: #218838;
        }

        .review-button {
            display: inline-block;
            padding: 8px 16px;
            margin-top: 10px;
            background-color: #ff9800;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1em;
        }

        .review-button:hover {
            background-color: #e68900;
        }

    </style>
</head>
<body>

<div class="container">
    <h1>Your Bookings</h1>

    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($booking = $result->fetch_assoc()): ?>
            <div class="booking-item">
                <h2><?php echo htmlspecialchars($booking['event_name'] ?? ''); ?></h2>
                <p><strong>Event Planner:</strong> <?php echo htmlspecialchars($booking['event_planner_name'] ?? ''); ?></p>
                <p><strong>Date:</strong> <?php echo htmlspecialchars($booking['event_date'] ?? ''); ?></p>
                <p><strong>Venue:</strong> <?php echo htmlspecialchars($booking['event_venue'] ?? ''); ?></p>
                <p><strong>Attendees:</strong> <?php echo htmlspecialchars($booking['attendees'] ?? ''); ?></p>
                <p><strong>Budget Range:</strong> <?php echo htmlspecialchars($booking['budget_range'] ?? ''); ?></p>
                <p><strong>Additional Requirements:</strong> <?php echo htmlspecialchars($booking['additional_requirements'] ?? ''); ?></p>
                <p class="status <?php echo strtolower($booking['status'] ?? ''); ?>">
                    <strong>Status:</strong> <?php echo htmlspecialchars($booking['status'] ?? ''); ?>
                </p>

                <?php if ($booking['bill_id']): ?>
                    <!-- Display the link to view the bill -->
                    <a href="view_bill.php?bill_id=<?php echo $booking['bill_id']; ?>" class="view-bill-button">View Bill</a>
                <?php else: ?>
                    <p>No bill generated for this booking yet.</p>
                <?php endif; ?>

                <!-- Review button with updated planner_id -->
                <a href="submit_review.php?planner_id=<?php echo htmlspecialchars($booking['planner_id']); ?>" class="review-button">Review</a>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No bookings found.</p>
    <?php endif; ?>

    <a href="/eventconnect/Registration/u_home.html" class="back-button">Back to Home</a>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
