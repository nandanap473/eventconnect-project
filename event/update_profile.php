<?php
session_start();

if (!isset($_SESSION['event_planner_id'])) {
    echo "Please log in first!";
    exit;
}

$planner_id = $_SESSION['event_planner_id'];

$servername = "localhost";
$username = "root";  // Your DB username
$password = "";  // Your DB password
$dbname = "eventconnect";  // Your DB name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$update_info_success = false;
$update_contact_success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input

    if (isset($_POST['first_name']) && isset($_POST['last_name']) && isset($_POST['experience']) && isset($_POST['about_us']) && isset($_POST['address'])) {

        // Input sanitization
        $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
        $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
        $experience = mysqli_real_escape_string($conn, $_POST['experience']);
        $about_us = mysqli_real_escape_string($conn, $_POST['about_us']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        
        // Input validation
        if (!empty($first_name) && !empty($last_name) && is_numeric($experience) && !empty($address)) {
            // Update Info section
            $sql_info = "UPDATE event_planners SET first_name = ?, last_name = ?, experience = ?, about_us = ?, address = ? WHERE id = ?";
            $stmt_info = $conn->prepare($sql_info);
            $stmt_info->bind_param("sssssi", $first_name, $last_name, $experience, $about_us, $address, $planner_id);
            
            if ($stmt_info->execute()) {
                $update_info_success = true;
            }

            $stmt_info->close();
        }
    }

    if (isset($_POST['phone']) && isset($_POST['email'])) {

        // Input sanitization
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);

        // Validate email format
        if (filter_var($email, FILTER_VALIDATE_EMAIL) && preg_match('/^[0-9]{10}$/', $phone)) {
            // Update Contact section
            $sql_contact = "UPDATE event_planners SET phone = ?, email = ? WHERE id = ?";
            $stmt_contact = $conn->prepare($sql_contact);
            $stmt_contact->bind_param("ssi", $phone, $email, $planner_id);

            if ($stmt_contact->execute()) {
                $update_contact_success = true;
            }

            $stmt_contact->close();
        }
    }

    // Redirect if either section is successfully updated
    if ($update_info_success || $update_contact_success) {
        header("Location: profile.php?update=success"); // Optionally add a success message
        exit;
    } else {
        // Log the error for debugging purposes
        error_log("Error updating profile: " . $conn->error);
        echo "Error updating profile. Please try again later.";
    }
}

$conn->close();
?>

