<?php
session_start();
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventconnect";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Get the logged-in user ID from the session
$user_id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
if (!$user_id) {
    // Redirect to login if user is not logged in
    header("Location: signin1.php");
    exit();
}

// Get the planner ID from the URL
$planner_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch planner details from the database
$query = "SELECT event_planners.id, event_planners.company_name, event_planners.email, event_planners.phone, event_planners.about_us,
           events.id AS event_id, events.budget_range, events.event_name, 
          GROUP_CONCAT(event_locations.location SEPARATOR ', ') AS locations
          FROM event_planners
          JOIN events ON event_planners.id = events.event_planner_id
          LEFT JOIN event_locations ON events.id = event_locations.event_id
          WHERE event_planners.id = ?
          GROUP BY events.id";
$photoQuery = "SELECT filename, description FROM photos WHERE event_planner_id = ?";
$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Preparation failed: " . $conn->error);
}
$stmt->bind_param("i", $planner_id);
$stmt->execute();
$result = $stmt->get_result();

$photoStmt = $conn->prepare($photoQuery);
if(!$photoStmt){
    die("Photo query preparation failed: " . $conn->error);
}
$photoStmt->bind_param("i",$planner_id);
$photoStmt->execute();
$photoResult = $photoStmt->get_result();


if ($result->num_rows > 0) {
  // Fetch the planner details for the header
  $planner = $result->fetch_assoc();
 ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planner Details</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .header {
            width: 100%;
            background-color: #3b5998;
            padding: 30px;
            text-align: center;
            color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .header h1{
            margin: 0;
            font-size: 2.5em;
        }
        .header p{
            margin: 10px 0;
            font-size: 1.1em;
        }
        .container{
            max-width: 1200px;
            width: 90%;
            margin-top: 20px;
        }
        .details {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .details:hover{
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .details h2{
            color: #3b5998;
            margin-bottom: 10px;
        }
        .gallery{
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .photo{
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            cursor: pointer;
        }
        .photo img{
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .photo:hover img{
            transform: scale(1.1);
        }
        .photo .description{
            position: absolute;
            bottom: 10px;
            left: 10px;
            background-color: rgba(0, 0, 0, 0.6);
            color: #fff;
            padding: 5px;
            border-radius: 5px;
            font-size: 1em;
            transition: opacity 0.3s;
            opacity: 0;
        }
        .photo:hover .description {
            opacity: 1;
        }
        #confirmationForm{
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            padding: 70px 80px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            z-index: 1000;
            width: 600px;
            max-width: 90%;
            animation: fadeIn 0.5 ease-in-out;
        }
        #confirmationForm h2{
            margin-top: 0;
            font-size: 1.8em;
            color: #3b5998;
            text-align: center;
        }
        #confirmationForm p {
            text-align: center;
            margin-bottom: 30px;
            color: #555;
            font-size: 1.6em;
        } 

        #confirmationForm form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        #confirmationForm input[type="text"],
        #confirmationForm input[type="text"],
        #confirmationForm input[type="date"],
        #confirmationForm input[type="text"],
        #confirmationForm input[type="text"],
        #confirmationForm input[type="text"],{
            padding: 15px;
            border: 2px solid #ccc;
            border-radius: 10px;
            font-size: 1.4em;
            transition: border 0.3s;
        }
        #confirmationForm input[type="text"]:focus,
        #confirmationForm input[type="text"]:focus,
        #confirmationForm input[type="date"]:focus,
        #confirmationForm input[type="text"]:focus,
        #confirmationForm input[type="text"]:focus,
        #confirmationForm input[type="text"]:focus {
            border-color: #3b5998;
            outline: none;
        }
        #confirmationForm button {
            padding: 12px;
            font-size: 1.1em;
            background-color: #3b5998;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        #confirmationForm button[type="submit"]:hover {
            background-color: #ffcc00;
        }

        #confirmationForm button[type="button"] {
            background-color: #ccc;
            color: #333;
        }

        #confirmationForm button[type="button"]:hover {
            background-color: #aaa;
        }
        #overlay{
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background : rgba(0, 0, 0, 0.5);
            z-index: 999;
        }
        @keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}
@media (max-width: 600px) {
    #confirmationForm {
        width: 90%;
        padding: 20px;
    }
}
        .footer {
            width: 100%;
            background-color: #3b5998;
            color: #fff;
            text-align: center;
            padding: 0px;
            position: fixed;
            bottom: 0;
            left: 0;
            box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
        }

        .footer a {
            color: #fff;
            text-decoration: none;
            margin: 0 10px;
        }
    </style>
</head>
<body>



  <div class="header">
        <h1><?php echo htmlspecialchars($planner['company_name']); ?></h1>
        <p>Email: <?php echo htmlspecialchars($planner['email']); ?> | Contact: <?php echo htmlspecialchars($planner['phone']); ?></p>
    </div>

    <div class="container">
        <?php
        // Loop through each event
        $result->data_seek(0); // Reset result pointer
        while ($event = $result->fetch_assoc()) {
            $event_id = $event['event_id'];
            $event_name = htmlspecialchars($event['event_name']);
            $budget_range = htmlspecialchars($event['budget_range']);
            $locations = htmlspecialchars($event['locations']);
        ?>
            <div class="details event-item" data-event-id="<?php echo $event_id; ?>" data-event-name="<?php echo $event_name; ?>">
                <h2><?php echo $event_name; ?></h2>
                <h3>Budget Range</h3>
                <p><?php echo $budget_range; ?></p>
                <h3>Locations Served</h3>
                <p><?php echo $locations; ?></p>

                
            </div>
        <?php 
    } 
    ?>
        <!-- Photo Gallery Section -->
        <h2>Photo Gallery</h2>
    <div class="gallery">
        <?php
        // Display photos from the photoResult
        if ($photoResult->num_rows > 0) {
            while ($photo = $photoResult->fetch_assoc()) {
                $filename = htmlspecialchars($photo['filename']);
                $description = htmlspecialchars($photo['description']);
                echo "<div class='photo'>";
                echo "<img src='uploads/$filename' alt='$description'>";
                echo "<div class='description'>$description</div>";
                echo "</div>";
            }
        } else {
            echo "<p>No photos available for this planner.</p>";
        }
        ?>
    </div>
</div>


    <!-- Confirmation Form -->
    <div id="confirmationForm">
        <h2>Confirm Your Selection</h2>
        <p id="selectedEventName"></p>
        <form action="submit_confirmation.php" method="POST">
            <input type="hidden" name="event_id" id="formEventId">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($user_id); ?>">
            <div>
                <label for="clientName">Your Name:</label>
                <input type="text" name="client_name" id="clientName" required>
            </div>
            <div>
                <label for="clientPhone">Your Phone No:</label>
                <input type="text" name="client_phone" id="clientPhone" required>
            </div>
            <div>
                <label for="eventDate">Date of Event:</label>
                <input type="date" name="event_date" id="eventDate" required>
            </div>
            <div>
                <label for="eventVenue">Venue of Event:</label>
                <input type="text" name="event_venue" id="eventVenue" required>
            </div>
            <div>
                <label for="attendees">No of Attendees:</label>
                <input type="text" name="attendees" id="attendees" required>
            </div>
            <div>
                <label for="additional_requirements">Additional Requirements:</label>
                <input type="text" name="additional_requirements" id="additional_requirements" required>
            </div>
            <button type="submit">Confirm</button>
            <button type="button" onclick="closeForm()">Cancel</button>
        </form>
    </div>

    <!-- Overlay -->
    <div id="overlay" onclick="closeForm()"></div>

    <?php
    } else {
        echo "<p>No events found for this planner.</p>";
    }


$conn->close();
?>

<div class="footer">
    <p>&copy; 2024 EventConnect. All Rights Reserved.</p>
</div>

<script>
    // Open the confirmation form
    function openForm(eventId, eventName) {
        document.getElementById('confirmationForm').style.display = 'block';
        document.getElementById('overlay').style.display = 'block';
        document.getElementById('formEventId').value = eventId;
        document.getElementById('selectedEventName').innerText = `Selected Event: ${eventName}`;
    }

    // Close the confirmation form
    function closeForm() {
        document.getElementById('confirmationForm').style.display = 'none';
        document.getElementById('overlay').style.display = 'none';
    }

    // Attach click event to each event container
    document.querySelectorAll('.event-item').forEach(item => {
        item.addEventListener('click', () => {
            const eventId = item.getAttribute('data-event-id');
            const eventName = item.getAttribute('data-event-name');
            openForm(eventId, eventName);
        });
    });
</script>

</body>
</html>