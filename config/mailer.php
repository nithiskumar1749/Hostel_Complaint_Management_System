<?php

require_once __DIR__ . "/../vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendOtpEmail($toEmail, $otp)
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
        $mail->Username = "nithis4949@gmail.com";

        // Gmail App Password (NOT your Gmail password)
        $mail->Password = "otnw mqmz nxrl okjt";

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

        $mail->Subject = "Password Reset OTP";

        $mail->Body = "
            <h2>Password Reset Request</h2>

            <p>Your OTP is:</p>

            <h1 style='color:blue;'>$otp</h1>

            <p>This OTP is valid for 5 minutes.</p>

            <p>If you did not request this, ignore this email.</p>
        ";

        $mail->AltBody =
            "Your OTP is: $otp. This OTP is valid for 5 minutes.";

        $mail->send();

        return true;
    } catch (Exception $e) {

        // Display the actual error while testing
        echo "<h3>Mail Error:</h3>";
        echo $mail->ErrorInfo;
        exit();

        // After successful testing, replace the above with:
        // return false;
    }
}
