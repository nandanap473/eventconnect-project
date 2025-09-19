<?php
$to = "nayanasivaji81@gmail.com";  // Replace with the recipient's email address
$subject = "Test Email";
$message = "This is a test email sent from localhost.";
$headers = "From: no-reply@yourdomain.com";  // Replace with your email address

if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully!";
} else {
    echo "Email failed to send.";
}
?>
