<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $userType = $_POST['userType'];
    $token = bin2hex(random_bytes(50));
    $expires = time() + 1800;

    $resetLink = "http://localhost/eventconnect/Registration/reset_password.php?token=" . $token . "&userType=" . urlencode($userType);

    require 'config.php';

    $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $email, $token, $expires);
    $stmt->execute();

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'eventconnect4@gmail.com';
        $mail->Password = 'xuhz qkuw juph gnby';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('eventconnect4@gmail.com', 'EventConnect');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Request';
        $mail->Body = "Click this link to reset your password: <a href='$resetLink'>$resetLink</a>";

        $mail->send();
        
        // Redirect with success message
        header("Location: forgot_password.html?message=success");
        exit;
    } catch (Exception $e) {
        // Redirect with error message
        header("Location: forgot_password.html?message=error");
        exit;
    }
}
?>
