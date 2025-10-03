<?php
require '/opt/lampp/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'makwanaprerak2003@gmail.com';
    $mail->Password   = 'fvux olcr enag nroa'; // Not your Gmail login password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->setFrom('makwanaprerak2003@gmail.com', 'Test Mail');
    $mail->addAddress('harshraithatha0@gmail.com', 'Receiver Name');

    $mail->isHTML(true);
    $mail->Subject = 'Test Email from PHPMailer';
    $mail->Body    = '<b>This is a test email sent using PHPMailer in XAMPP.</b>';

    $mail->send();
    echo 'Message has been sent successfully!';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
