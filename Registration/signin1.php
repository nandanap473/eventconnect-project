<?php
session_start(); // Start the session

// Database connection
$servername = "localhost";
$username = "root"; // Update with your DB username
$password = ""; // Update with your DB password
$dbname = "eventconnect"; // Update with your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Assuming you have user authentication logic here
if ($user_authenticated) {
    $_SESSION['event_planner_id'] = $row['id']; // Use the correct field name from your database
    $_SESSION['username'] = $row['username']; // Optional, for user display purposes
    header('Location: ../event/home.php');
    exit();
} else {
    echo "<script>alert('Invalid login credentials'); window.location.href = 'signin1.php';</script>";
}

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userType = $_POST['userType'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare and bind the SQL statement based on user type
    if ($userType == "customer") {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    } else {
        $stmt = $conn->prepare("SELECT * FROM event_planners WHERE email = ?");
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        if (password_verify($password, $row['password'])) {
            if ($userType == "customer") {
                $_SESSION['id'] = $row['id'];
                header("Location: u_home.html");
                exit();
            } else {
                $_SESSION['event_planner_id'] = $row['id'];
                header("Location: http://localhost/eventconnect/event/home.php");
                exit();
            }
        } else {
            // Redirect with an error message if password is incorrect
            header("Location: signin.php?error=" . urlencode("Invalid email or password"));
            exit();
        }
    } else {
        // Redirect with an error message if no user was found
        header("Location: signin.php?error=" . urlencode("Invalid email or password"));
        exit();
    }

    $stmt->close();
}

$conn->close();
?>

