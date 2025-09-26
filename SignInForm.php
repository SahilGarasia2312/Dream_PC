<?php session_start(); ?><!--
START: Sign Form

Additional Classes:
.nk-sign-form-light
-->
<div class="nk-sign-form" >
    <div class="nk-gap-5"></div>
    <div class="container">
        <div class="row">
            <div class="col-lg-4 offset-lg-4 col-md-6 offset-md-3">
                <div class="nk-sign-form-container">
                    <div class="nk-sign-form-toggle h3">
                        <a href="#" class="nk-sign-form-login-toggle active">Log In</a>
                        <a href="#" class="nk-sign-form-register-toggle">Register</a>
                    </div>
                    <div class="nk-gap-2" ></div>

                    <!-- START: Login Form -->
                    <span id="LGF" class="nk-sign-form-login active" >
                        <input class="form-control" name="EmailId"    type="text" placeholder="Enter Email" id="Lemail" required>
                        <span class="err" id="Lemmessage"></span>

                        <div class="nk-gap-2"> </div>

                        <input class="form-control" type="password" name="Password" placeholder="Enter Password" id="Lpassword" required>
                        <span class="err" id="Lpsmessage"></span>

                        <div class="nk-gap-2"></div>


                        <div class="form-check float-left">
                            <!--                            <label class="form-check-label">
                                                            <input type="checkbox" class="form-check-input">
                                                            Remember Me
                                                        </label>-->
                        </div>
                        <div class="nk-gap-2"></div>
                        <div class="nk-gap-2"></div>

                        <button class="nk-btn nk-btn-color-white link-effect-4  float-right" id="Lbutton" name="Lbutton">Log In</button>
                        <div class="nk-gap-2"></div>


                        <div class="clearfix"></div>
                        <div class="nk-gap-1"></div>
                        <a class=" float-right" href="Profile-forgotpassword.php">forgotPassword?</a>
                    </span>
                    <!-- END: Login Form -->


                    <span class="nk-sign-form-register"  id="loginForm"   >
                        <input type="text" class="form-control" name="username" placeholder="Username" id="username" required>
<!--                        <input class="form-control" type="text" placeholder="Username">-->
                        <span class="err" id="Usrmessage"></span>

                        <div class="nk-gap-2"></div>



                        <input type="text" class="form-control" name="phoneNumber" placeholder="Phone Number" id="phoneNumber" maxlength="10" required>
                        <span class="err" id="phnmessage"></span>

                        <div class="nk-gap-2"></div>


                        <input type="text" class="form-control" name="address" placeholder="Address" id="address" required>
                        <span class="err" id="addmessage"></span>

                        <div class="nk-gap-2"></div>
                        <input type="email" class="form-control" name="email" id="email"  placeholder="Email" required>
                        <span class="err" id="emmessage"></span>

                        <div class="nk-gap-2"></div>

                        <input type="password" class="form-control"  id="password"  name="password" placeholder="Password" required>
                        <span class="err" id="psmessage"></span>

                        <div class="nk-gap-2"></div>





<!--                        <input class="form-control" type="text" id="VEROTP"  name="VEROTP" placeholder="OTP">-->
                        <div id="OTP-con" style="display: none;">
                            <input type="text" id="EOTP" name="EOTP" placeholder="Enter OTP" class="form-control" maxlength="6" required>
                            <span class="err"  id="message"></span>

                            <button class="nk-btn nk-btn-color-white link-effect-4 float-right" id="SBOTP" name="SBOTP" >Submit OTP / Register</button>

                        </div>
                        <div class="nk-gap-2"></div>
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        <div id="OTP-btn" class="login-form-btn-container">
                            <button class="nk-btn nk-btn-color-white link-effect-4 float-right"   name="SOTP" id="SOTP">Send OTP</button>
                        </div>



                        <!--<button class="nk-btn nk-btn-color-white link-effect-4 float-right" name="Rbutton">Register</button>-->
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="nk-gap-5"></div>
</div>
<!-- END: Sign Form -->

<script>
    $(document).ready(function () {
        $("#SOTP").on("click", function () {
            // Perform validation for the OTP send button
            var valid = true;

            // Validate username
            var username = $("#username").val();
            if (username.trim() === "") {
                valid = false;
                $("#Usrmessage").text("Username is required.");
            } else {
                $("#Usrmessage").hide();
            }

            // Validate phone number
            var phoneNumber = $("#phoneNumber").val();
            if (phoneNumber.trim() === "") {
                valid = false;
                $("#phnmessage").text("Phone Number is required.");
            } else if (!/^\d{10}$/.test(phoneNumber)) {
                valid = false;
                $("#phnmessage").text("Please enter a valid 10-digit phone number.");
            } else {
                $("#phnmessage").hide();
            }

            // Validate address
            var address = $("#address").val();
            if (address.trim() === "") {
                valid = false;
                $("#addmessage").text("Address is required.");
            } else {
                $("#addmessage").hide();
            }


            // Validate email
            var email = $("#email").val();
            if (email.trim() === "") {
                valid = false;
                $("#emmessage").text("Email is required.");
            } else if (!/^[\w-]+(\.[\w-]+)*@([\w-]+\.)+[a-zA-Z]{2,7}$/.test(email)) {
                valid = false;
                $("#emmessage").text("Please enter a valid email address.");
            } else {
                $("#emmessage").hide();
            }


            // Validate password
            var password = $("#password").val();
            if (password.length < 1) {
                valid = false;
                $("#psmessage").text("Password is required.");
            } else if (password.length < 6) {
                valid = false;
                $("#psmessage").text("Password should be at least 6 characters long.");
            } else {
                $("#psmessage").hide();
            }

            if (valid) {
                $("#message").text("");

                var email = $("#email").val();
                $.ajax({
                    url: "send_otp.php",
                    method: "POST",
                    data: {email: email},
                    success: function (response) {
                        //                               $("#message").text("OTP Sent Successful");
                        $("#message").html(response);

                        $("#OTP-btn").hide();

                        $("#OTP-con").show();
                    }

                });
            }
        });

        $("#SBOTP").on("click", function () {
            // Perform validation for the OTP submit button
            var validOTP = true;

            // Validate OTP
            var otp = $("#EOTP").val();
            if (!/^\d{6}$/.test(otp)) {
                validOTP = false;
                $("#message").text("Please enter a valid 6-digit OTP.");
            } else {
            }

            if (validOTP) {
                $("#message").text("");

                var otp = $("#EOTP").val();
                var username = $("#username").val();
                var password = $("#password").val();
                var email = $("#email").val();
                var address = $("#address").val();
                var phoneNumber = $("#phoneNumber").val();

                $.ajax({
                    url: "verify_otp.php",
                    method: "POST",
                    data: {
                        otp: otp,
                        username: username,
                        password: password,
                        email: email,
                        address: address,
                        phoneNumber: phoneNumber
                    },
                    success: function (response) {
                        $("#message").html(response);

                    }
                });

            }
        });
    });
</script>

<script>
    $(document).ready(function () {
        $("#Lbutton").on("click", function () {
            // Perform validation for the OTP send button
            var valid = true;
            // Validate email
            var email = $("#Lemail").val();
            if (email.trim() === "") {
                valid = false;
                $("#Lemmessage").text("Email is required.");
            } else if (!/^[\w-]+(\.[\w-]+)*@([\w-]+\.)+[a-zA-Z]{2,7}$/.test(email)) {
                valid = false;
                $("#Lemmessage").text("Please enter a valid email address.");
            } else {
                $("#Lemmessage").hide();
            }


            // Validate password
            var password = $("#Lpassword").val();
            if (password.length < 1) {
                valid = false;
                $("#Lpsmessage").text("Password is required.");
            } else if (password.length < 6) {
                valid = false;
                $("#Lpsmessage").text("Password should be at least 6 characters long.");
            } else {
                $("#Lpsmessage").hide();
            }

            if (valid) {
                var email = $("#Lemail").val();
                var password = $("#Lpassword").val();

                $.ajax({
                    url: "LoginData.php",
                    method: "POST",
                    data: {
                        email: email,
                        password: password,
                    },
                    success: function (response) {
                                                $("#message").html(response);
                     }

                });
            }
        });
    });
</script>