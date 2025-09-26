<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
       <button class="btn btn-primary" onclick="payNow()">Pay Now</button>
        <button class="btn btn-secondary" onclick="payCash()">Pay Cash</button>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    // Function to handle Razorpay payment
    function payNow() {
        var options = {
            "key": "rzp_test_CbaFn85iuQGSSG",   
            "amount": 45 *100, // Amount in paise
            "currency": "INR",
            "name": "Your Company Name",
            "description": "Service Payment",
            "handler": function (response) {
                // This function will be executed when payment is successful
                alert("Payment successful! Payment ID: " + response.razorpay_payment_id);
                // You can perform further actions like updating payment status in the database
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
    }
</script>
    </body>
</html>
