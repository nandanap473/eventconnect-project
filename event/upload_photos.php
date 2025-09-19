<?php
session_start();
header('Content-Type: application/json');

// Directory to save uploaded files
$uploadDirectory = 'uploads/';
$response = ['status' => 'error', 'message' => 'An error occurred while uploading.'];

// Check if the form submission method is POST, file is uploaded, and event planner is logged in
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo']) && isset($_SESSION['event_planner_id'])) {
    $photo = $_FILES['photo'];
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $event_planner_id = $_SESSION['event_planner_id']; // Fetch event_planner_id from session

    // Validate description
    if (empty($description)) {
        $response['message'] = 'Description is required.';
        echo json_encode($response);
        exit;
    }

    // Validate the photo file
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($photo['type'], $allowedTypes)) {
        $response['message'] = 'Only JPG, PNG, and GIF files are allowed.';
        echo json_encode($response);
        exit;
    }

    // Ensure upload directory exists
    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0755, true);
    }

    // Generate a unique name for the uploaded file
    $fileName = uniqid() . '_' . basename($photo['name']);
    $targetFilePath = $uploadDirectory . $fileName;

    // Attempt to move the uploaded file to the target directory
    if (move_uploaded_file($photo['tmp_name'], $targetFilePath)) {
        // Optional: Save file path and description to the database
        $db = new mysqli('localhost', 'root', '', 'eventconnect');

        // Check if the database connection is successful
        if ($db->connect_error) {
            $response['message'] = 'Database connection failed: ' . $db->connect_error;
        } else {
            // Prepare and execute the SQL statement to insert file info into the photos table
            $stmt = $db->prepare("INSERT INTO photos (event_planner_id, filename, description, upload_time) VALUES (?, ?, ?, NOW())");
            $stmt->bind_param("iss", $event_planner_id, $fileName, $description);
            
            if ($stmt->execute()) {
                // Get the newly inserted photo's ID
                $newPhotoId = $stmt->insert_id;

                // Prepare the response with the photo information
                $response['status'] = 'success';
                $response['message'] = 'Photo uploaded successfully!';
                $response['photo'] = [
                    'id' => $newPhotoId,
                    'filename' => $fileName,
                    'description' => $description,
                    'upload_time' => date('Y-m-d H:i:s') // Current timestamp for consistency
                ];
            } else {
                $response['message'] = 'Failed to save file information in the database.';
            }

            $stmt->close();
            $db->close();
        }
    } else {
        $response['message'] = 'Failed to upload the photo.';
    }
} else {
    $response['message'] = 'Unauthorized access or missing data.';
}

// Return the JSON response
echo json_encode($response);
