<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Correct paths based on your PHPMailer folder structure
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

/**
 * sendEmail2 - Generic email sender for notifications
 * @param string $toEmail  Recipient email address
 * @param string $subject  Email subject
 * @param string $body     Email body (HTML allowed)
 * @return bool            True if email sent, false otherwise
 */
function sendEmail2($toEmail, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        // SMTP Settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'yeshvikaahari@gmail.com'; // Your Gmail
        $mail->Password   = 'miqowzrgwcmkyopz';       // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Email headers
        $mail->setFrom('yeshvikaahari@gmail.com', 'Trackaroo Support');
        $mail->addAddress($toEmail);

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }
}
?>
