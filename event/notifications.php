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

// Query to fetch pending notifications
$query = "SELECT * FROM notifications WHERE status = 'pending'";
$stmt = $conn->prepare($query);
$stmt->execute();
$notificationResult = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Notifications</title>
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
        }

        /* Notification Card Styles */
        .notification-card {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .notification-card h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
        }

        .notification-card p {
            font-size: 1em;
            margin: 5px 0;
        }

        /* Buttons */
        .action-buttons {
            margin-top: 10px;
        }

        .btn-accept, .btn-reject {
            padding: 10px 20px;
            margin-right: 10px;
            border: none;
            cursor: pointer;
            font-size: 1em;
            border-radius: 5px;
        }

        .btn-accept {
            background-color: #4CAF50;
            color: white;
        }

        .btn-reject {
            background-color: #f44336;
            color: white;
        }

        .btn-accept:hover {
            background-color: #45a049;
        }

        .btn-reject:hover {
            background-color: #e53935;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .notification-card {
                padding: 15px;
                margin-bottom: 10px;
            }

            .action-buttons {
                display: block;
                text-align: center;
            }

            .btn-accept, .btn-reject {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Event Notifications</h2>

        <!-- Display notifications -->
        <?php
        while ($notification = $notificationResult->fetch_assoc()) {
            $event_id = $notification['event_id'];

            // Query to fetch booking details for this event
            $bookingQuery = "SELECT * FROM bookings WHERE status = 'pending' AND event_id = ?";
            $bookingStmt = $conn->prepare($bookingQuery);
            $bookingStmt->bind_param("i", $event_id);
            $bookingStmt->execute();
            $bookingResult = $bookingStmt->get_result();

            // Display booking details within each notification
            while ($booking = $bookingResult->fetch_assoc()) {
                echo "<div class='notification-card'>";
                echo "<h3>Event: " . htmlspecialchars($notification['message']) . "</h3>";
                echo "<p><strong>Client:</strong> " . htmlspecialchars($booking['client_name'] ?? 'N/A') . " | <strong>Phone:</strong> " . htmlspecialchars($booking['client_phone'] ?? 'N/A') . "</p>";
                echo "<p><strong>Venue:</strong> " . htmlspecialchars($booking['event_venue'] ?? 'N/A') . " | <strong>Date:</strong> " . htmlspecialchars($booking['event_date'] ?? 'N/A') . "</p>";
                echo "<p><strong>Attendees:</strong> " . htmlspecialchars($booking['attendees'] ?? 'N/A') . "</p>";

                // Form for accepting or rejecting the notification
                echo "<form method='POST' action='accept_reject.php'>";
                echo "<input type='hidden' name='notification_id' value='" . htmlspecialchars($notification['id']) . "'>";
                echo "<input type='hidden' name='booking_id' value='" . htmlspecialchars($booking['id']) . "'>";

                // Accept and Reject buttons
                echo "<div class='action-buttons'>";
                echo "<button type='submit' name='response' value='Accept' class='btn-accept'>Accept</button>";
                echo "<button type='submit' name='response' value='Reject' class='btn-reject'>Reject</button>";
                echo "</div>";
                echo "</form>";
                echo "</div>";
            }
            $bookingStmt->close();
        }

        // Close the statement and connection
        $stmt->close();
        $conn->close();
        ?>
    </div>
</body>
</html>
