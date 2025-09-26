<?php

session_start();    
$enteredOTP = $_POST['otp'];
$Sended_OTP=$_SESSION['otp'];
if (isset($enteredOTP) && isset($Sended_OTP)) {
      if ($enteredOTP == $Sended_OTP ) {
        echo "success";
    } else {
        echo "failure"; 
    }
}  
?>
