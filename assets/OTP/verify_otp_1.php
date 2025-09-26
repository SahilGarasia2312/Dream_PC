<?php
// Verify the OTP entered by the user
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'];
  $otp = $_POST['otp'];

  // Retrieve the OTP associated with the email from the database and compare it with the entered OTP
  // If they match, consider it a successful login, and proceed accordingly

  // For simplicity, let's assume the OTP is stored in an associative array (you should replace this with your database query)
  $otpDatabase = [
    'user1@example.com' => '123456', // The OTP should be hashed in a real-world scenario
    'user2@example.com' => '789012',
  ];

  if (isset($otpDatabase[$email]) && $otpDatabase[$email] === $otp) {
    echo 'success';
  } else {
    echo 'error';
  }
}
