<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['Phone'];
    $subject = $_POST['subject'];
    $message = $_POST['comments'];

    // ================== 1. Send Email ==================
    $mail = new PHPMailer(true);
    $emailSent = false;

    try {
        // SMTP Configuration (Example for Gmail)
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'sivakumarb3928@gmail.com';
        $mail->Password = 'sqwy eleh iunc cjsu';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // Sender & Recipient
        $mail->setFrom($email, $name);
        $mail->addAddress('daniel.jorimts@gmail.com');

        // Email Content
        $mail->isHTML(true);
        $mail->Subject = "New Contact: $subject";
        $mail->Body = "
            <h2>New Contact Form Submission</h2>
            <p><strong>Name:</strong> $name</p>
            <p><strong>Email:</strong> $email</p>
            <p><strong>Phone:</strong> $phone</p>
            <p><strong>Message:</strong><br>" . nl2br($message) . "</p>
        ";

        $emailSent = $mail->send();
    } catch (Exception $e) {
        // Log error instead of dying
        error_log("Email failed: " . $mail->ErrorInfo);
    }

    // ================== 2. Send WhatsApp Message ==================
    $whatsapp_msg = "New Contact Form Submission%0A%0A";
    $whatsapp_msg .= "Name: " . urlencode($name) . "%0A";
    $whatsapp_msg .= "Email: " . urlencode($email) . "%0A";
    $whatsapp_msg .= "Phone: " . urlencode($phone) . "%0A";
    $whatsapp_msg .= "Subject: " . urlencode($subject) . "%0A";
    $whatsapp_msg .= "Message: " . urlencode($message);

    // Clear any previous output
    if (ob_get_length()) ob_clean();
    
    // Redirect to WhatsApp
    header("Location: https://wa.me/918754973205?text=$whatsapp_msg");
    exit();
} else {
    header("Location: index.html");
    exit();
}
?>