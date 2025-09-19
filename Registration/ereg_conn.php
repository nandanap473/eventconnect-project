<?php
session_start();
// Database connection parameters
$servername = "localhost"; // Change as needed
$username = "root"; // Change to your database username
$password = ""; // Change to your database password
$dbname = "eventconnect"; // Change to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $company_name = $conn->real_escape_string($_POST['company_name']);
    $website = $conn->real_escape_string($_POST['website']);
    $license_id = $conn->real_escape_string($_POST['license_id']);
    $gstin = $conn->real_escape_string($_POST['gstin']);
    $upi_id = $conn->real_escape_string($_POST['upi_id']);
    $address = $conn->real_escape_string($_POST['address']);
    $experience = $conn->real_escape_string($_POST['experience']);
    $user_name = $conn->real_escape_string($_POST['user_name']);
    $password = $_POST['password']; // Plain text password
    $confirm_password = $_POST['confirm_password'];

  

    // Validate passwords match
    if ($password !== $confirm_password) {
        echo "Passwords do not match.";
        exit;
    }

    // Hash the password after validation
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Validate mobile number (Indian phone numbers starting with 6, 7, 8, or 9, and exactly 10 digits)
    if (!preg_match("/^[6-9]\d{9}$/", $phone)) {
        echo "Please enter a valid mobile number starting with 6, 7, 8, or 9 and exactly 10 digits.";
        exit;
    }


    // SQL query to insert data
    $sql = "INSERT INTO event_planners(first_name, last_name, email, phone, company_name, website, license_id, gstin, upi_id, address, experience, user_name, password) 
            VALUES ('$first_name', '$last_name', '$email', '$phone', '$company_name', '$website', '$license_id', '$gstin', '$upi_id', '$address', '$experience', '$user_name', '$hashed_password')";


if ($conn->query($sql) === TRUE) {
    // Get the newly created event planner ID
    $event_planner_id = $conn->insert_id;

    // Set session variables
    $_SESSION['event_planner_id'] = $event_planner_id;
    $_SESSION['username'] = $user_name;

    // Redirect to home.php
    header("Location: http://localhost/eventconnect/event/home.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
} else {
echo "<script>alert('Passwords do not match.'); window.location.href = 'esign.html';</script>";
}



$conn->close();


?>

