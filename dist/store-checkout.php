
<?php
session_start();
error_reporting(0);
include './databaseconnection.php';
include './common_function.php';
?>
<!DOCTYPE html-->


    
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="_nK">
            <title>DREAM PC |  PC Customization</title>
<link rel="icon" type="image/png" href="assets/logo/icons8-motherboard-96.png">


    <!-- START: Styles -->

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300i,400,400i,700%7cMarcellus+SC" rel="stylesheet">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="assets/vendor/bootstrap/dist/css/bootstrap.min.css">

    <!-- FontAwesome -->
    <script defer src="assets/vendor/fontawesome-free/js/all.js"></script>
    <script defer src="assets/vendor/fontawesome-free/js/v4-shims.js"></script>

    <!-- IonIcons -->
    <link rel="stylesheet" href="assets/vendor/ionicons/css/ionicons.min.css">

    <!-- Revolution Slider -->
    <link rel="stylesheet" href="assets/vendor/revolution/css/settings.css">
    <link rel="stylesheet" href="assets/vendor/revolution/css/layers.css">
    <link rel="stylesheet" href="assets/vendor/revolution/css/navigation.css">

    <!-- Flickity -->
    <link rel="stylesheet" href="assets/vendor/flickity/dist/flickity.min.css">

    <!-- Photoswipe -->
    <link rel="stylesheet" href="assets/vendor/photoswipe/dist/photoswipe.css">
    <link rel="stylesheet" href="assets/vendor/photoswipe/dist/default-skin/default-skin.css">

    <!-- DateTimePicker -->
    <link rel="stylesheet" href="assets/vendor/jquery-datetimepicker/build/jquery.datetimepicker.min.css">

    <!-- Summernote -->
    <link rel="stylesheet" href="assets/vendor/summernote/dist/summernote-bs4.css">

    <!-- GODLIKE -->
    <link rel="stylesheet" href="assets/css/godlike.css">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/custom.css">
    
    <!-- END: Styles -->

    <!-- jQuery -->
    <script src="assets/vendor/jquery/dist/jquery.min.js"></script>
    
    
</head>


<!--
    Additional Classes:
        .nk-page-boxed
-->
<body>
    <!-- START: Page Preloader -->
<div class="nk-preloader">
    
<!--         Preloader animation
         data-close-... data used for closing preloader
         data-open-...  data used for opening preloader-->
    
    <div class="nk-preloader-bg"
         style="background-color: #000;"
         data-close-frames="23"
         data-close-speed="1.2"
         data-close-sprites="./assets/images/preloader-bg.png"
         data-open-frames="23"
         data-open-speed="1.2"
         data-open-sprites="./assets/images/preloader-bg-bw.png">
    </div>

    <div class="nk-preloader-content">
        <div>
            <img class="nk-img" src="assets/logo/logo31.png" alt="GodLike - Gaming Bootstrap 4 Template" width="170">
            <div class="nk-preloader-animation"></div>
        </div>
    </div>

    <div class="nk-preloader-skip">Skip</div>
</div>
<!-- END: Page Preloader -->

    
        <!--
    START: Page Video Background

    Additional Attributes:
        data-video - Youtube/Vimeo/self-hosted video urls.
            self-hosted video example:
            data-video="mp4:./video/local-video.mp4,webm:./video/local-video.webm,ogv:./video/local-video.ogv"
        data-video-loop - loop video (true/false)
        data-video-mute - mute video music (true/false)
        data-video-volume - volume of video music (0-100)
        data-video-start-time - video start time in seconds
        data-video-end-time - video end time in seconds
        data-video-pause-on-page-leave - pause video when the page not in focus (true/false)
-->
<div class="nk-page-background op-5" data-video="https://youtu.be/UkeDo1LhUqQ" data-video-loop="true" data-video-mute="true" data-video-volume="0" data-video-start-time="0" data-video-end-time="0" data-video-pause-on-page-leave="true" style="background-image: url('assets/images/page-background.jpg');"></div>
<!-- END: Page Background -->

<!--
    START: Page Audio Background

    Additional Attributes:
        data-audio - URL to audio file
        data-audio-volume - audio volume (0-100)
        data-audio-autoplay - autoplay audio (true/false)
        data-audio-loop - loop audio (true/false)
        data-audio-pause-on-page-leave - pause video when the page not in focus (true/false)
-->
<div class="nk-page-background-audio d-none" data-audio="assets/mp3/purpleplanetmusic-desolation.mp3" data-audio-volume="100" data-audio-autoplay="true" data-audio-loop="true" data-audio-pause-on-page-leave="true"></div>
<!-- END: Page Background -->

    
    
<!-- START: Page Border -->
<div class="nk-page-border">
    <div class="nk-page-border-t"></div>
    <div class="nk-page-border-r"></div>
    <div class="nk-page-border-b"></div>
    <div class="nk-page-border-l"></div>
</div>
<!-- END: Page Border -->


    
        



<!--
    Additional Classes:
        .nk-header-opaque
-->
<?php include './Header.php';?>

    
    
    
    
    
        

<!--
    START: Right Navbar

    Additional Classes:
        .nk-navbar-right-side
        .nk-navbar-left-side
        .nk-navbar-lg
        .nk-navbar-align-center
        .nk-navbar-align-right
        .nk-navbar-overlay-content
        .nk-navbar-light
        .nk-navbar-no-link-effect
-->

<nav class="nk-navbar nk-navbar-side nk-navbar-right-side nk-navbar-lg nk-navbar-align-center nk-navbar-overlay-content" id="nk-side">
    
    <div class="nk-navbar-bg">
        <div class="bg-image">
            <img src="assets/images/bg-nav-side.jpg" alt="" class="jarallax-img">
        </div>
    </div>
    

    <div class="nano">
        <div class="nano-content">
            <div class="nk-nav-table">
                
                <div class="nk-nav-row">
                    <a href="index.php" class="nk-nav-logo">
                        <img src="assets/logo/logo31.png" alt="" width="150">
                    </a>
                </div>
                
                <div class="nk-nav-row nk-nav-row-full nk-nav-row-center">
                    <ul class="nk-nav">
                        <li class=" ">
            <a href="page-contact.php">
                Contact</a>
        </li><li class=" ">
            <a href="page-coming-soon.php">
                Coming Soon</a>
        </li><li class=" ">
            <a href="page-404.php">
                404</a>
        </li><li class=" ">
            <a href="page-age-check.php">
                Age Check</a>
        </li><li class=" nk-drop-item">
            <a href="#">
                Sub Menu Example</a><ul class="dropdown">
                    <li class=" ">
            <a href="#1">
                Sub Item 1</a>
        </li><li class=" nk-drop-item">
            <a href="#2">
                Sub Item 2</a><ul class="dropdown">
                    <li class=" ">
            <a href="#1">
                Sub Item 1</a>
        </li><li class=" ">
            <a href="#2">
                Sub Item 2</a>
        </li>
                </ul>
        </li><li class=" nk-drop-item">
            <a href="#3">
                Sub Item 3</a><ul class="dropdown">
                    <li class=" ">
            <a href="#">
                Sub Item</a>
        </li>
                </ul>
        </li><li class=" nk-drop-item">
            <a href="#4">
                Sub Item 4</a><ul class="dropdown">
                    <li class=" ">
            <a href="#">
                Sub Item</a>
        </li>
                </ul>
        </li>
                </ul>
        </li>
                    </ul>
                </div>
                <div class="nk-nav-row">
                    <div class="nk-nav-footer">
                        &copy; 2018 nK Group Inc. Developed in association with LoremInc. IpsumCompany, SitAmmetGroup, CumSit and related logos are registered trademarks. All Rights Reserved.
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
<!-- END: Right Navbar -->

    
    
        <!--
    START: Navbar Mobile

    Additional Classes:
        .nk-navbar-left-side
        .nk-navbar-right-side
        .nk-navbar-lg
        .nk-navbar-overlay-content
        .nk-navbar-light
        .nk-navbar-no-link-effect
-->
<div id="nk-nav-mobile" class="nk-navbar nk-navbar-side nk-navbar-left-side nk-navbar-overlay-content d-lg-none">
    <div class="nano">
        <div class="nano-content">
            <a href="index.php" class="nk-nav-logo">
                <img src="assets/logo/logo31.png" alt="" width="90">
            </a>
            <div class="nk-navbar-mobile-content">
                <ul class="nk-nav">
                    <!-- Here will be inserted menu from [data-mobile-menu="#nk-nav-mobile"] -->
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- END: Navbar Mobile -->

    

    <div class="nk-main">
        
            

        

        
    <div class="container">
        <div class="nk-gap-4"></div>

        <div class="nk-store nk-store-checkout">
            <div class="row vertical-gap lg-gap">
                <div class="col-md-6">

                    <!-- START: Billing Details -->
                    <div class="nk-box-3 bg-dark-1">
                        <h3 class="nk-title h4 text-center">Billing Details</h3>
                        <div class="nk-gap"></div>
                        <form action="#" class="nk-form nk-form-style-1">
                            <div class="row vertical-gap">
                                <div class="col-sm-6">
                                    <input type="text" class="form-control required" name="fname" placeholder="First Name *">
                                </div>
                                <div class="col-sm-6">
                                    <input type="text" class="form-control required" name="lname" placeholder="Last Name *">
                                </div>
                            </div>

                            <div class="nk-gap-2"></div>
                            <input type="text" class="form-control" name="company" placeholder="Company Name">

                            <div class="nk-gap-2"></div>
                            <div class="row vertical-gap">
                                <div class="col-sm-6">
                                    <input type="email" class="form-control required" name="email" placeholder="Email Address *">
                                </div>
                                <div class="col-sm-6">
                                    <input type="tel" class="form-control required" name="phone" placeholder="Phone *">
                                </div>
                            </div>

                            <div class="nk-gap-2"></div>
                            <select name="country" class="form-control required">
                                <option value="">Select a country...</option>
                            </select>

                            <div class="nk-gap-2"></div>
                            <input type="text" class="form-control required" name="address" placeholder="Address *">

                            <div class="nk-gap-2"></div>
                            <input type="text" class="form-control required" name="city" placeholder="City *">

                            <div class="nk-gap-2"></div>
                            <div class="row vertical-gap">
                                <div class="col-sm-6">
                                    <input type="email" class="form-control required" name="country" placeholder="Country *">
                                </div>
                                <div class="col-sm-6">
                                    <input type="tel" class="form-control required" name="zip" placeholder="ZIP *">
                                </div>
                            </div>

                            <div class="nk-gap-2"></div>
                            <label class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input">
                                <span class="custom-control-indicator"></span>
                                Create an account?
                            </label>
                        </form>
                    </div>
                    <!-- END: Billing Details -->

                </div>
                <div class="col-md-6">
                    <!-- START: Notes -->
                    <div class="nk-box-3 bg-dark-1">
                        <form action="#" class="nk-form nk-form-style-1">
                            <label class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input">
                                <span class="custom-control-indicator"></span>
                                Ship to different address?
                            </label>

                            <div class="nk-gap-2"></div>
                            <textarea type="text" class="form-control" name="notes" placeholder="Order Notes" rows="6"></textarea>
                        </form>
                    </div>
                    <!-- END: Notes -->

                </div>
            </div>

            <!-- START: Order Products -->
            <div class="nk-gap-3"></div>
            <div class="nk-box-3 bg-dark-1">
                <h3 class="nk-title h4 text-center">Your Order</h3>
                <div class="nk-gap"></div>
                <div class="table-responsive">
                    <table class="table table-bordered nk-store-cart-order">
                        <thead class="thead-default">
                            <tr>
                                <th class="nk-product-cart-title">Product</th>
                                <th class="nk-product-cart-total">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                                <tr>
                                    <td class="nk-product-cart-title">
                                        Men Tshirt &times; 1
                                    </td>
                                    <td class="nk-product-cart-total">
                                        $67.00
                                    </td>
                                </tr>
                            
                                <tr>
                                    <td class="nk-product-cart-title">
                                        Men Hoodie &times; 2
                                    </td>
                                    <td class="nk-product-cart-total">
                                        $250.00
                                    </td>
                                </tr>
                            
                            <tr class="nk-store-cart-totals-subtotal">
                                <td>
                                    Subtotal
                                </td>
                                <td>
                                    $317.00
                                </td>
                            </tr>
                            <tr class="nk-store-cart-totals-shipping">
                                <td>
                                    Shipping
                                </td>
                                <td>
                                    Free Shipping
                                </td>
                            </tr>
                            <tr class="nk-store-cart-totals-total">
                                <td>
                                    Total
                                </td>
                                <td>
                                    $317.00
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- END: Order Products -->

            <div class="nk-gap-1"></div>
            <a class="nk-btn nk-btn-lg link-effect-4 float-right" href="#">Place Order</a>
            <div class="clearfix"></div>
        </div>

        <div class="nk-gap-4"></div>
        <div class="nk-gap-3"></div>
    </div>


        
            <!-- START: Footer -->
<!--
    Additional Classes:
        .nk-footer-parallax
        .nk-footer-parallax-opacity
-->
<?php include './Footer.php';?>
<!-- END: Footer -->

        
    </div>

    

     


    <!--
    START: Side Buttons
        .nk-side-buttons-visible
-->
<div class="nk-side-buttons nk-side-buttons-visible">
    <ul>
        <li>
            <a href="https://nkdev.info" target="_blank" class="nk-btn nk-btn-lg link-effect-4">Keep in Touch</a>
        </li>
        <li>
            <span class="nk-btn nk-btn-lg nk-btn-icon nk-bg-audio-toggle">
                <span class="icon">
                    <span class="ion-android-volume-up nk-bg-audio-pause-icon"></span>
                    <span class="ion-android-volume-off nk-bg-audio-play-icon"></span>
                </span>
            </span>
        </li>
        <li class="nk-scroll-top">
            <span class="nk-btn nk-btn-lg nk-btn-icon">
                <span class="icon ion-ios-arrow-up"></span>
            </span>
        </li>
    </ul>
</div>
<!-- END: Side Buttons -->


    
        <?php include './Search.php';?>

    

    
        <?php include './ShopingCart.php';?>

    

    
        <?php include './SignInForm.php';?>

    

    
<?php include './Scripts.php';?>


    
</body>
</html>
