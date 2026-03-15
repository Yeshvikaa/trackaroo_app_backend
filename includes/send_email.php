<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Correct paths based on phpmain-master folder structure
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

function sendOtpEmail($toEmail, $otp) {
    $mail = new PHPMailer(true);
    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'yeshvikaahari@gmail.com'; // Your Gmail address
        $mail->Password   = 'miqowzrgwcmkyopz'; // Your Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Email headers
        $mail->setFrom('yeshvikaahari@gmail.com', 'Trackaroo Support');
        $mail->addAddress($toEmail);

        // Content
        $mail->isHTML(true);
        $mail->Subject = "Your OTP Code - Trackaroo";
        $mail->Body    = "<p>Your OTP for password reset is: <b>$otp</b></p><p>It will expire in 5 minutes.</p>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Optional: Log error $e->getMessage()
        return false;
    }
}
?>
