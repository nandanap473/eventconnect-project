<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Events - Event Connect</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet"/>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: #f3e8d9;
            color: #000;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            background-color: #fff;
            z-index: 10;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .logo {
            font-size: 24px;
        }
        .nav-container {
            display: flex;
            align-items: center;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .notification-icon {
            margin-right: 5px;
            font-size: 18px;
            color: #000;
        }
        .nav-links a {
            text-decoration: none;
            color: #000;
            padding: 10px 15px;
            transition: background-color 0.3s;
        }
        .nav-links a:hover {
            background-color: #e0e0e0;
            border-radius: 5px;
        }
        .search-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            width: 100%;
            max-width: 800px;
            height: 100vh;
            margin: auto;
        }
        .search-bar {
            display: flex;
            flex-direction: column;
            width: 100%;
            align-items: center;
            max-width: 700px;
            position: relative;
        }
        .search-bar input {
            padding: 15px;
            font-size: 18px;
            border: 1px solid #ccc;
            border-radius: 10px;
            width: 100%;
            max-width: 700px;
        }
        .search-bar button {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            padding: 10px 20px;
            font-size: 18px;
            border: none;
            background-color: #e75480;
            color: white;
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .search-bar button:hover {
            background-color: #d1436c;
        }
        .results {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            width: 100%;
            padding: 20px;
            margin-top: 20px;
        }
        .results h2 {
            grid-column: 1 / -1;
            color: #333;
            font-weight: bold;
            text-align: center;
        }
        .event-planner-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
            overflow: hidden;
        }
        .event-planner-card:hover {
            transform: scale(1.02);
        }
        .event-planner-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-bottom: 1px solid #ddd;
        }
        .event-planner-info {
            padding: 15px;
        }
        .event-planner-info strong {
            color: #e75480;
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
        }
        .event-planner-info .email {
            color: #333;
            font-size: 14px;
        }
        footer {
            padding: 20px;
            text-align: center;
            background-color: #fff;
            color: #000;
            position: sticky;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <i class="fas fa-link"></i> Event Connect
        </div>
        <nav class="nav-container">
            <div class="nav-links">
                <div class="notification-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <a href="#">Bookings</a>
                <a href="aboutus.html">About us</a>
                <a href="logout.html">Logout</a>
            </div>
        </nav>
    </header>

    <div class="search-container">
        <div class="search-bar">
            <form method="GET" action="">
                <input type="text" name="event_name" placeholder="Search for events..." required />
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>

        <div class="results">
            <?php
            error_reporting(E_ALL);
            ini_set('display_errors', 1);

            if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET['event_name'])) {
                $host = 'localhost';
                $db = 'eventconnect';
                $user = 'root';
                $pass = '';

                try {
                    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
                    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                } catch (PDOException $e) {
                    error_log("Database connection failed: " . $e->getMessage());
                    exit;
                }

                $event_name = filter_input(INPUT_GET, 'event_name', FILTER_SANITIZE_SPECIAL_CHARS);

                $query = "SELECT event_planners.company_name, event_planners.email 
                          FROM event_planners 
                          JOIN events ON event_planners.id = events.event_planner_id
                          WHERE events.event_name = :event_name";

                $params = [':event_name' => $event_name];

                try {
                    $stmt = $pdo->prepare($query);
                    $stmt->execute($params);
                    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if (empty($results)) {
                        echo "<p>No event planners found for the specified event name.</p>";
                    } else {
                        echo "<h2>Search Results</h2>";
                        foreach ($results as $row) {
                            echo "<div class='event-planner-card'>";
                            echo "<img src='https://via.placeholder.com/300x150' alt='Event Planner Image' class='event-planner-image' />";
                            echo "<div class='event-planner-info'>";
                            echo "<strong>Event Planner:</strong> " . htmlspecialchars($row['company_name']) . "<br>";
                            echo "<span class='email'><i class='fas fa-envelope'></i> " . htmlspecialchars($row['email']) . "</span>";
                            echo "</div>";
                            echo "</div>";
                        }
                    }
                } catch (PDOException $e) {
                    echo "<p>An error occurred while fetching results.</p>";
                    error_log("Query failed: " . $e->getMessage());
                }
            }
            ?>
        </div>
    </div>

    <footer>
        <div>Copyright ©2024 EventConnect</div>
    </footer>
</body>
</html>
