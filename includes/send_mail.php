<?php
// includes/send_mail.php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // If using Composer, else include PHPMailer files manually

function sendEmail($to, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        // SMTP Settings (Example: Gmail)
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; 
        $mail->SMTPAuth   = true;
        $mail->Username   = 'marketing.10m.in@gmail.com';     
        $mail->Password   = 'copfyfhoshkdomne';  
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        // Settings
        $mail->setFrom('no-reply@courseportal.com', 'Course Portal');
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
?>