<?php
// Start the session
session_start();

// Database connection code
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventconnect";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the session for the planner ID exists
if (!isset($_SESSION['event_planner_id'])) {
    die("Planner ID is not set in session. Please login first.");
}

// Get the planner ID from the session
$planner_id = $_SESSION['event_planner_id'];

// Fetch all confirmed bookings for the event planner
$fetchBookingsQuery = "
    SELECT b.id, e.event_name, b.event_date, b.event_venue, b.attendees,b.additional_requirements, b.client_name,b.client_id
    FROM bookings b
    JOIN events e ON b.event_id = e.id
    JOIN users c ON b.client_id = c.id
    WHERE b.planner_id = ? AND b.status = 'Confirmed'
";
$stmt = $conn->prepare($fetchBookingsQuery);
$stmt->bind_param("i", $planner_id);  // We pass only the planner_id here
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- Include Font Awesome -->
    <style>
         body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f9;
        }
        
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            margin-bottom: 30px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007BFF;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Button Styling */
        .view-details {
            background-color: #28a745;
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .view-details:hover {
            background-color: #218838;
        }

        /* Modal Styling */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
            animation: fadeIn 0.3s;
        }

        .modal-content {
            background-color: #fff;
            margin: 15% auto;
            padding: 30px;
            border-radius: 8px;
            width: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            animation: slideIn 0.4s ease-out;
        }

        .close {
            color: #aaa;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
        }

        /* Modal Content */
        #modalContent {
            font-size: 16px;
            line-height: 1.6;
            color: #333;
        }
        .bill-generation {
            background-color: #ffc107;
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .bill-generation:hover {
            background-color: #e0a800;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-50%); }
            to { transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modal-content {
                width: 80%;
            }

            table {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <h2>All Confirmed Bookings</h2>
    <table>
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Event Date</th>
                <th>Venue</th>
                <th>Number of Attendees</th>
                <th>Requirements</th>
                <th>Client Name</th>
                <th>Action</th>
                <th>Bill Generation</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr class='booking-row' data-id='" . $row['id'] . "' data-event-name='" . htmlspecialchars($row['event_name']) . "' data-event-date='" . $row['event_date'] . "' data-venue='" . htmlspecialchars($row['event_venue']) . "' data-attendees='" . $row['attendees'] ."' data-event-req='" . htmlspecialchars($row['additional_requirements']) . "' data-client-name='" . htmlspecialchars($row['client_name']) . "'>";
                    echo "<td>" . htmlspecialchars($row['event_name'] ?? '') . "</td>";
                    echo "<td>" . date("F j, Y, g:i a", strtotime($row['event_date'])) . "</td>";
                    echo "<td>" . htmlspecialchars($row['event_venue'] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row['attendees'] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row['additional_requirements'] ?? '') . "</td>";
                    echo "<td>" . htmlspecialchars($row['client_name'] ?? '') . "</td>";
                    echo "<td><a href='#' class='view-details' data-id='" . $row['id'] . "'><i class='fas fa-book'></i> View Details</a></td>";
                    echo "<td><a href='generate_bill.php?booking_id=" . $row['id'] . "' class='bill-generation'><i class='fas fa-file-invoice'></i> Generate Bill</a></td>"; 
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No confirmed bookings found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Modal for Booking Details -->
    <div id="bookingModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>Booking Details</h3>
            <div id="modalContent">
                <!-- Booking details will go here dynamically -->
            </div>
        </div>
    </div>

    <script>
        // Get modal and other elements
        var modal = document.getElementById("bookingModal");
        var closeBtn = document.getElementsByClassName("close")[0];

        // When the user clicks on "View Details" link
        var viewDetailsLinks = document.querySelectorAll('.view-details');
        viewDetailsLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                e.preventDefault(); // Prevent the default link behavior

                var bookingId = this.getAttribute('data-id');  // Get the booking ID from data-id attribute

                // Fetch booking details via AJAX
                fetch('booking_details.php?booking_id=' + bookingId)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            let content = `
                                <strong>Event Name:</strong> ${data.event_name}<br>
                                <strong>Event Date:</strong> ${data.event_date}<br>
                                <strong>Venue:</strong> ${data.venue}<br>
                                <strong>Number of Attendees:</strong> ${data.attendees}<br>
                                <strong>Client Name:</strong> ${data.client_name}<br>
                                <strong>Client Email:</strong> ${data.client_email}<br>
                                <strong>Client Phone:</strong> ${data.client_phone}<br>
                            `;
                            document.getElementById('modalContent').innerHTML = content;
                            modal.style.display = 'block'; // Show the modal
                        } else {
                            alert('No details found for this booking.');
                        }
                    })
                    .catch(error => console.error('Error fetching booking details:', error));
            });
        });

        // When the user clicks on <span> (x), close the modal
        closeBtn.onclick = function() {
            modal.style.display = "none";
        }

        // Close the modal if the user clicks anywhere outside it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
