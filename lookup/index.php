<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Planners</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <style>
       body {
            font-family: Arial, sans-serif;
            background-image: url('baloon.jpg');
            background-size: cover;
            margin: 0;
            padding: 0;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }
        .header {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px 20px;
            background-color: rgba(255, 255, 255, 0.8);
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            box-sizing: border-box;
        }
        .header .center, .header .right {
            display: flex;
            align-items: center;
        }
        .header .right {
            position: absolute;
            right: 20px;
        }
        .header a {
            text-decoration: none;
            color: #333;
            margin-right: 20px;
        }
        .title {
            text-align: center;
            margin: 100px 0 40px 0;
        }
        .title img {
            width: 300px;
            cursor: pointer;
        }
        .filters {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
        .filters select, .filters button {
            padding: 10px;
            margin-right: 10px;
            border-radius: 10px;
        }
        .filters button {
            background-color: #e75480;
            color: white;
            cursor: pointer;
            border: none;
            padding: 10px 20px;
        }
        .content {
            text-align: center;
            padding-bottom: 60px;
        }
        .cards {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .card {
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 280px;
            text-align: center;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-10px);
            
        }
        .logo-container {
            position: relative;
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
        }
        .company-logo {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 20px;
            border: 2px solid #e75480;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transform: rotata(-3deg);
            transition: transform 0.3s ease;
        
        }
        .company-logo:hover {
            transform: rotate(0deg) scale(1.05);
        }
        .info {
            padding: 10px 0;
        }
        h3 {
            margin: 10px 0;
            color: #333;
        }
        p {
            color: #666;
            font-size: 0.9em;
        }
        footer {
            background-color: rgba(255, 255, 255, 0.8);
            text-align: center;
            padding: 20px 0;
            width: 100%;
            position: fixed;
            bottom: 0;
            left: 0;
            z-index: 10;
        }
        footer a {
            text-decoration: none;
            color: #333;
            margin: 0 15px;
        }
    </style>
</head>
<body>


<?php
// Get the event type from the URL
$event_type = isset($_GET['event_type']) ? $_GET['event_type'] : '';

// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$database = "eventconnect";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle filtering based on budget and location (from the form submission)
$planner_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$budget_range = isset($_GET['budget_range']) ? $_GET['budget_range'] : '';
$location = isset($_GET['location']) ? $_GET['location'] : '';

// Prepare SQL query
$query =  "SELECT DISTINCT event_planners.id, event_planners.company_name,event_planners.email, event_planners.profile_image
           FROM event_planners  
           JOIN events ON event_planners.id = events.event_planner_id 
           LEFT JOIN event_locations ON event_locations.event_id = events.id WHERE events.event_name = ?";
$params = [$event_type];

// Add conditions based on budget and location if selected
if (!empty($budget_range)) {
    $range = explode("-", $budget_range);
    $query .= " AND events.budget_range >= ? AND events.budget_range <= ?";
    array_push($params, $range[0], $range[1]);
}
if (!empty($location)) {
    $query .= " AND event_locations.location = ?";
    array_push($params, $location);
}

// Prepare and execute the query
$stmt = $conn->prepare($query);
$stmt->bind_param(str_repeat("s", count($params)), ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="header">
    <div class="center">
        <a href="/eventconnect/Registration/search.php"><i class="fas fa-search"></i> Search</a>
        <a href="#"><i class="fas fa-question-circle"></i> Help</a>
        <a href="/eventconnect/Registration/u_home.html"><i class="fas fa-home"></i> Home</a>
    </div>
    <div class="right">
        <a href="http://localhost/eventconnect\Registration\logout.php">Logout <i class="fas fa-sign-out-alt"></i></a>
    </div>
</div>


<!-- Title Section with Event Type Display -->
<div class="title">
    <h1><?php echo htmlspecialchars($event_type); ?></h1>
    <p>Find your event planner by filtering based on budget and location</p>
</div>

<!-- Filters Form -->
<form method="GET" action="index.php">
    <div class="filters">
        <!-- Hidden Event Type Field -->
        <input type="hidden" name="event_type" value="<?php echo htmlspecialchars($event_type); ?>">


        <!-- Budget Filter -->
        <select name="budget_range">
            <option value="">Select Budget Range</option>
            <option value="30,000-50,000">&#8377;30,000-&#8377;50,000</option>
            <option value="50,000-1,00,000">&#8377;50,000-&#8377;1,00,000</option>
            <option value="1,00,000-3,00,000">&#8377;1,00,000-&#8377;3,00,000</option>
            <option value="3,00,000-5,00,000">&#8377;3,00,000-&#8377;5,00,000</option>
            <option value="5,00,000-7,00,000">&#8377;5,00,000-&#8377;7,00,000</option>
            <option value="7,00,000-above">&#8377;7,00,000 - above</option>
        </select>

        <!-- Location Filter -->
        <select name="location">
            <option value="">Select Location</option>
            <option value="trivandrum">Trivandrum</option>
            <option value="kollam">Kollam</option>
            <option value="pathanamthitta">Pathanamthitta</option>
            <option value="alappuzha">Alappuzha</option>
            <option value="kottayam">Kottayam</option>
            <option value="idukki">Idukki</option>
            <option value="ernakulam">Ernakulam</option>
            <option value="thrissur">Thrissur</option>
            <option value="palakkad">Palakkad</option>
            <option value="malappuram">Malappuram</option>
            <option value="kozhikode">Kozhikode</option>
            <option value="wayanad">Wayanad</option>
            <option value="kannur">Kannur</option>
            <option value="kasargod">Kasargod</option>
        </select>

        <!-- Submit Button -->
        <button type="submit">Filter</button>
    </div>
</form>

<!-- Results Section -->
<div class="content">
    <div class="cards">
    <?php
        if ($result->num_rows > 0) {
            while ($planner = $result->fetch_assoc()) {
                // Set the logo path (use a default image if logo is not provided)
                $logo = !empty($planner['logo']) ? htmlspecialchars($planner['logo']) : 'uploads/placeholder.png';
                echo '<div class="card">';
                echo '<a href="planner_details.php?id=' . htmlspecialchars($planner['id']) . '">';
                echo '<div class="logo-container">';
                echo '<img src="' . $logo . '" alt="Company Logo" class="company-logo">';
                echo '</div>';
                echo '<div class="info">';
                echo '<h3>' . htmlspecialchars($planner['company_name']) . '</h3>';
                echo '<p>Email: ' . htmlspecialchars($planner['email']) . '</p>';
                echo '</div>';
                echo '</a>';
                echo '</div>';

            }
        } else {
            echo '<p>No event planners match the selected criteria.</p>';
        }
        ?>
    </div>
</div>
<script>
    function redirectToDetails(plannerId) {
        // Redirect to the planner details page
        window.location.href = 'planner_details.php?id=' + plannerId;
    }
</script>

<!-- Footer Section -->
<footer>
      <div>Copyright ©2024 EventConnect</div>
</footer>

<?php
// Close the database connection
$conn->close();
?>

</body>
</html>
