<?php
session_start();

// Ensure the event planner is logged in
if (!isset($_SESSION['event_planner_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in first!']);
    exit;
}

$planner_id = $_SESSION['event_planner_id'];

// Check if a file is uploaded
if (isset($_FILES['profile_image'])) {
    $file = $_FILES['profile_image'];
    
    // File properties
    $fileName = $file['name'];
    $fileTmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];
    $fileType = $file['type'];

    // Allowed file extensions
    $allowed = array('jpg', 'jpeg', 'png', 'gif');
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    // Validate file type
    if (in_array($fileExt, $allowed)) {
        if ($fileError === 0) {
            if ($fileSize < 5000000) { // Limit size to 5MB
                $fileNewName = "profile_" . time() . "." . $fileExt;
                $fileDestination = "uploads/" . $fileNewName;

                // Move the uploaded file to the desired directory
                if (move_uploaded_file($fileTmpName, $fileDestination)) {
                    // Database connection
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "eventconnect";
                    
                    $conn = new mysqli($servername, $username, $password, $dbname);
                    
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Prepare and bind statement to update profile image
                    $sql = "UPDATE event_planners SET profile_image = ? WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("si", $fileDestination, $planner_id);

                    if ($stmt->execute()) {
                        echo json_encode(['status' => 'success', 'message' => 'Profile picture updated successfully!']);
                    } else {
                        echo json_encode(['status' => 'error', 'message' => 'Error updating profile picture in the database.']);
                    }

                    $stmt->close();
                    $conn->close();
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'There was an error uploading your file.']);
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Your file is too big!']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'There was an error uploading your file!']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'You cannot upload files of this type!']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'No file uploaded!']);
}
?>

