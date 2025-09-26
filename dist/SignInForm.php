<?php
 session_start();?><!--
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
                    <span class="nk-sign-form-login active" >
                        <input class="form-control" id="EmailId"name="EmailId" type="text" placeholder="Username or Email">
                        <div class="nk-gap-2"></div>

                        <input class="form-control" type="password" name="Password" placeholder="Password">
                        <div class="nk-gap-2"></div>


                        <div class="form-check float-left">
                            <!--                            <label class="form-check-label">
                                                            <input type="checkbox" class="form-check-input">
                                                            Remember Me
                                                        </label>-->
                        </div>
                        <div class="nk-gap-2"></div>
                        <div class="nk-gap-2"></div>

                        <button class="nk-btn nk-btn-color-white link-effect-4  float-right" name="Lbutton">Log In</button>
                        <div class="nk-gap-2"></div>


                        <div class="clearfix"></div>
                        <div class="nk-gap-1"></div>
                        <a class=" float-right" href="Profile-forgotpassword.php">Lost Password?</a>
                    </span>
                    <!-- END: Login Form -->


                    <span class="nk-sign-form-register"  id="loginForm"   >
                        <input type="text" class="form-control" name="username" placeholder="Username" id="username" required>
<!--                        <input class="form-control" type="text" placeholder="Username">-->
                        <div class="nk-gap-2"></div>
 
                        <input type="email" class="form-control" name="email" id="EmailId" placeholder="Email" required>
                        <div class="nk-gap-2"></div>
                        
                        <input type="password" class="form-control" name="password" placeholder="Password" required>
                        <div class="nk-gap-2"></div>
                        <input type="text" class="form-control" name="address" placeholder="Address" id="address" required>
                        <div class="nk-gap-2"></div>

                        <input type="text" class="form-control" name="phoneNumber" placeholder="Phone Number" id="phoneNumber" maxlength="10" required>
                        <div class="nk-gap-2"></div>

                        <input class="form-control" type="text" id="VEROTP"  name="VEROTP" placeholder="OTP">
                        <span id="message"></span>

                        <div class="nk-gap-2"></div>
                        <button class="nk-btn nk-btn-color-white link-effect-4 float-right" onclick="verifyOTP()"   id="verifyOTPBtn"  name="SOTP">Submit OTP</button>
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        <button class="nk-btn nk-btn-color-white link-effect-4 float-right"  id="sendOTPBtn" onclick="sendOTP()"  name="GOTP">Get OTP</button>

                        <!--                        <div class="float-left">A password will be emailed to you.</div>-->
                        <button class="nk-btn nk-btn-color-white link-effect-4 float-right" name="Rbutton">Register</button>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="nk-gap-5"></div>
</div>
<!-- END: Sign Form -->

<?php
//error_reporting(0);
//if (isset($_POST['Rbutton'])) {
//    $username = $_POST['username'];
//    $password = $_POST['password'];
//    $email = $_POST['email'];
//    $address = $_POST['address'];
//    $phoneNumber = $_POST['phoneNumber'];
//
//    $user = "INSERT INTO user_table (username, user_email, password, user_address, user_mobile) 
//             VALUES ('$username', '$email', '$password', '$address', '$phoneNumber')";
//
//    if ($conn->query($user)) {
//        echo "<script>alert('Registration Successfull')</script>";
//    } else {
//        echo "Error: " . $sql . "<br>" . $conn->error;
//    }
//}
?>
<?php
//
//    $Emailid = $_POST['EmailId'];
//
//                $select = "select * from user_table";
//                $result_id = mysqli_query($conn, $select);
//                $row = mysqli_fetch_array($result_id);
//
//                if (isset($_POST['Lbutton'])) {
//                    $Password = $_POST['Password'];
//                    $select_query = "SELECT * FROM user_table WHERE user_email = '$Emailid' AND password = '$Password' ";
//                    $result = mysqli_query($conn, $select_query);
//                    $row_data = mysqli_fetch_array($result);
//                    $row_count = mysqli_num_rows($result);
//                    $cust_id = $row_data['user_id'];
//                    $cname = $row_data['username'];
//
//                    echo $_SESSION['user_id'];
//                    $_SESSION['Customer_Name'] = $cname;
//                    $_SESSION['Customer_Email'] = $Emailid;
//                    $_SESSION['Customer_Password'] = $Password;
//                    echo 'session started.';
//
//                    if ($row_count > 0) {
//                        echo "<script>alert('login successfully.')</script>";
//
//                        echo "<script>window.location.href='Profile.php'</script>";
//                    } else {
//                        echo "<script>        alert('please enter valid Email Id and Password!');
//</script>";
//                    }
//                }
//            
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function sendOTP() {
        const email = document.getElementById('EmailId').value;
        const xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function () {
            if (this.readyState === 4 && this.status === 200) {
                document.getElementById('message').innerText = 'OTP sent to your email. Please check and enter the OTP below.';
            }
        };
        xhr.open('POST', 'send_otp.php', true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhr.send('email=' + email);
    }

    function verifyOTP() {
        const email = document.getElementById('EmailId').value;
        const otp = document.getElementById('VEROTP').value;

        const xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function () {
            if (this.readyState === 4) {
                if (this.status === 200) {
                    document.getElementById('message').innerText = 'Login successful!'; 
                 } else {
                    document.getElementById('message').innerText = 'Invalid OTP. Please try again.';
                }
            }
        };
        xhr.open('POST', 'verify_otp.php', true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhr.send('email=' + email + '&otp=' + otp);
    }

</script>
