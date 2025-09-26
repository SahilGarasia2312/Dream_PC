<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require './vendor/phpmailer/phpmailer/src/Exception.php';
require './vendor/phpmailer/phpmailer/src/PHPMailer.php';
require './vendor/phpmailer/phpmailer/src/SMTP.php';

session_start();
// Generate and send OTP to the user's email
     $email = $_POST['email'];
    $otp = mt_rand(100000, 999999); // Function to generate a random OTP
    // Save the generated OTP and the email in the database for verification later
    // Code to send the OTP to the user's email (e.g., using PHPMailer or other email libraries)
    // Replace the placeholders below with your actual SMTP settings
    $mail = new PHPMailer(true);

         // Server settings
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
        $mail->isSMTP();                                            // Send using SMTP
        $mail->Host = 'smtp.gmail.com';                      // Set the SMTP server to send through
        $mail->SMTPAuth = true;                                  // Enable SMTP authentication
        $mail->Username = 'projectdreampc06@gmail.com';        // SMTP username
        $mail->Password = 'bnnfcpzxuxfbssdk';                  // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;           // Enable implicit TLS encryption
        $mail->Port = 465;                                  // TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
        // Recipients
        $mail->setFrom('projectdreampc06@gmail.com', 'Dream PC');
        $mail->addAddress("bca2021sstd@gmail.com");                                 // Recipient's email address
        // Content
        $mail->isHTML(true);                                      // Set email format to HTML
        $mail->Subject = 'Dream PC Login OTP Authenticaton';                         // Set the subject of the email
        $mail->Body = '<div style="text-align: center;">
                        <img src="https://cdn2.f-cdn.com/contestentries/105005/9116874/5418c4a76d506_thumb900.jpg" alt="Dream PC" style="width: 150px; height: auto;">
                        <h2>Hello,</h2>
                        <p>Thank you for choosing our service! Please use the following One-Time Password (OTP) to complete your account verification:</p>
                        <h3 style="font-weight: bold;  font-size: 28px;">' . $otp . '</h3>
                        <p>If you did not request this OTP, please ignore this email.</p>
                        <p>Best regards,<br><b style=" color:#fd7e14    ;font-family:monospace; font-size: 38px;">DREAM PC</b></p>
                     </div>';      // Set the OTP in the email body
        $mail->AltBody = 'Your OTP is: ' . $otp;                  // Set the OTP for non-HTML mail clients

    if ($mail->send()) {
        echo 'success';
    } else {
        echo 'error';
    }
?>