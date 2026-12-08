<?php

require_once __DIR__ . "/../vendor/autoload.php";
require_once "config.local.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendOtpEmail($toEmail, $otp, $subject = "Password Reset OTP", $title = "Password Reset Request")
{
    $mail = new PHPMailer(true);

    try {

        // ===========================
        // SMTP Configuration
        // ===========================

        $mail->isSMTP();

        $mail->Host = "smtp.gmail.com";

        $mail->SMTPAuth = true;

        // Gmail account used to send OTP
        $mail->Username = SMTP_USERNAME;


        // Gmail App Password (NOT your Gmail password)
        $mail->Password = SMTP_PASSWORD;

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = 587;

        // Uncomment this only while debugging
        // $mail->SMTPDebug = 2;

        // ===========================
        // Sender Details
        // ===========================

        $mail->setFrom(
            "nithis4949@gmail.com",
            "Hostel Complaint Management System"
        );

        // ===========================
        // Receiver
        // ===========================

        $mail->addAddress($toEmail);

        // ===========================
        // Email Content
        // ===========================

        $mail->isHTML(true);

        $mail->Subject = $subject;

        $mail->Body = "
            <h2>" . htmlspecialchars($title) . "</h2>

            <p>Your OTP is:</p>

            <h1 style='color:blue;'>$otp</h1>

            <p>This OTP is valid for 10 minutes.</p>

            <p>If you did not request this, ignore this email.</p>
        ";

        $mail->AltBody =
            "Your OTP is: $otp. This OTP is valid for 10 minutes.";

        $mail->send();

        return true;
    } catch (Exception $e) {

        error_log("Mail Error: " . $mail->ErrorInfo);
        return false;
    }
}
