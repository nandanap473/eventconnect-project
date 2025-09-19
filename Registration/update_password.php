<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['token'];
    $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $userType = $_POST['userType'];  // 'customer' or 'planner'
    $table = $userType === 'customer' ? 'users' : 'event_planners';

    // Verify token and check expiration
    $stmt = $conn->prepare("SELECT email, expires FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($email, $expires);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && $expires >= time()) {
        // Delete the token after successful validation
        $stmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();

        // Update the password in the appropriate table
        $stmt = $conn->prepare("UPDATE $table SET password = ? WHERE email = ?");
        $stmt->bind_param("ss", $newPassword, $email);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            // Redirect to login page after successful password update
            header("Location: signin.php");
            exit();  // Stop script execution after redirection
        } else {
            echo "Password update failed. Please try again.";
        }
    } else {
        echo "Invalid or expired token.";
    }
}
?>
