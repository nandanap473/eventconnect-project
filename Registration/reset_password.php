<?php
// Start session (if needed for error messages or user authentication)
session_start();

// Check if token and userType are passed in the URL
if (!isset($_GET['token']) || !isset($_GET['userType'])) {
    echo "Invalid request.";
    exit;
}

$token = $_GET['token'];
$userType = $_GET['userType'];

// Handle form submission (after the form is posted)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // Basic validation: check if passwords match
    if ($password !== $confirmPassword) {
        $errorMessage = "Passwords do not match!";
    } else {
        // Sanitize and hash the password
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        // Here, you would need to validate the token and user type,
        // then update the password in the database.

        // Example of updating password for user (pseudo code)
        // if ($userType == 'customer') {
        //     update_customer_password($token, $passwordHash);
        // } else {
        //     update_event_planner_password($token, $passwordHash);
        // }

        // Redirect to success page or login page after update
        header("Location: signin.php"); // Or any other page you choose
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="reset-password-box">
            <h2>Reset Password</h2>

            <!-- Show any error message from PHP -->
            <?php if (isset($errorMessage)): ?>
                <div class="error"><?php echo $errorMessage; ?></div>
            <?php endif; ?>
            
            <!-- Password Reset Form -->
            <form id="resetPasswordForm" action="reset_password.php?token=<?php echo $token; ?>&userType=<?php echo $userType; ?>" method="POST">
                <input type="hidden" name="token" value="<?php echo $token; ?>">
                <input type="hidden" name="userType" value="<?php echo $userType; ?>">
                
                <label for="password">New Password:</label>
                <input type="password" id="password" name="password" required>
                
                <label for="confirmPassword">Confirm New Password:</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
                
                <button type="submit">Update Password</button>
            </form>

            <div class="error"></div>
        </div>
    </div>
</body>
</html>
