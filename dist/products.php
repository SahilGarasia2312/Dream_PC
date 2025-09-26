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
<!--        <div class="nk-page-background op-5" data-video="https://youtu.be/UkeDo1LhUqQ" data-video-loop="true" data-video-mute="true" data-video-volume="0" data-video-start-time="0" data-video-end-time="0" data-video-pause-on-page-leave="true" style="background-image: url('assets/images/page-background.jpg');"></div>-->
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







        <?php include './Header.php'; ?>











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

                <div class="nk-store">

                    <!-- START: Products List -->
                    <div class="row no-gutters ">
                       <?php
                       getproducts(); ?>
                    </div>
                    <!-- END: Products List -->

                    <div class="nk-gap-5"></div>

                    <!-- START: Pagination -->
                    <div class="nk-pagination nk-pagination-center">
                        <nav>
                            <a href="#">1</a>
                            <a href="#">2</a>
                            <a class="nk-pagination-current-white" href="#">3</a>
                            <a href="#">4</a>
                            <span>...</span>
                        </nav>
                    </div>
                    <!-- END: Pagination -->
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
            <?php include './Footer.php'; ?>
            <!-- END: Footer -->


        </div>



        <!--
        START: Share Buttons
            .nk-share-buttons-left
        -->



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



        <!--
    START: Search

    Additional Classes:
        .nk-search-light
        -->
        <div class="nk-search">
            <div class="container">
                <form action="#">
                    <fieldset class="form-group nk-search-field">
                        <input type="text" class="form-control" id="searchInput" placeholder="Search..." name="s">
                        <label for="searchInput"><i class="ion-ios-search"></i></label>
                    </fieldset>
                </form>
            </div>
        </div>
        <!-- END: Search -->




        <!--
    START: Shopping Cart

    Additional Classes:
        .nk-cart-light
        -->
        <div class="nk-cart">
            <div class="nk-gap-2"></div>
            <div class="container">
                <div class="nk-store nk-store-cart">
                    <div class="table-responsive">
                        <table class="table nk-store-cart-products">
                            <tbody>

                                <tr>
                                    <td class="nk-product-cart-thumb">
                                        <a href="store-product.php" class="nk-post-image">
                                            <img src="assets/images/product-2-sm.png" alt="Men Tshirt" class="nk-img">
                                        </a>
                                    </td>
                                    <td class="nk-product-cart-title">
                                        <h2 class="nk-post-title h5">
                                            <a href="store-product.php">Men Tshirt</a>
                                        </h2>
                                    </td>
                                    <td class="nk-product-cart-price">$67.00</td>
                                    <td class="nk-product-cart-quantity">
                                        1
                                    </td>
                                    <td class="nk-product-cart-total">
                                        $67.00
                                    </td>
                                    <td class="nk-product-cart-remove"><a href="#"><span class="ion-trash-b"></span></a></td>
                                </tr>

                                <tr>
                                    <td class="nk-product-cart-thumb">
                                        <a href="store-product.php" class="nk-post-image">
                                            <img src="assets/images/product-4-sm.png" alt="Men Hoodie" class="nk-img">
                                        </a>
                                    </td>
                                    <td class="nk-product-cart-title">
                                        <h2 class="nk-post-title h5">
                                            <a href="store-product.php">Men Hoodie</a>
                                        </h2>
                                    </td>
                                    <td class="nk-product-cart-price">$125.00 <del>$145.00</del></td>
                                    <td class="nk-product-cart-quantity">
                                        2
                                    </td>
                                    <td class="nk-product-cart-total">
                                        $250.00
                                    </td>
                                    <td class="nk-product-cart-remove"><a href="#"><span class="ion-trash-b"></span></a></td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <div class="nk-gap-2"></div>
                    <div class="nk-cart-total">
                        Total <span>$317</span>
                    </div>

                    <div class="nk-gap-3"></div>
                    <div class="nk-cart-btns">
                        <a href="#" class="nk-btn nk-btn-lg nk-btn-color-main-1 link-effect-4">
                            Go to Checkout
                        </a>
                        &nbsp;&nbsp;&nbsp;&nbsp;
                        <a href="#" class="nk-btn nk-btn-lg link-effect-4 nk-cart-toggle">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
            <div class="nk-gap-5"></div>
        </div>
        <!-- END: Shopping Cart -->




        <!--
    START: Sign Form

    Additional Classes:
        .nk-sign-form-light
        -->
        <div class="nk-sign-form">
            <div class="nk-gap-5"></div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 offset-lg-4 col-md-6 offset-md-3">
                        <div class="nk-sign-form-container">
                            <div class="nk-sign-form-toggle h3">
                                <a href="#" class="nk-sign-form-login-toggle active">Log In</a>
                                <a href="#" class="nk-sign-form-register-toggle">Register</a>
                            </div>
                            <div class="nk-gap-2"></div>

                            <!-- START: Login Form -->
                            <form class="nk-sign-form-login active" action="#">
                                <input class="form-control" type="text" placeholder="Username or Email">
                                <div class="nk-gap-2"></div>

                                <input class="form-control" type="password" placeholder="Password">
                                <div class="nk-gap-2"></div>

                                <div class="form-check float-left">
                                    <label class="form-check-label">
                                        <input type="checkbox" class="form-check-input">
                                        Remember Me
                                    </label>
                                </div>
                                <button class="nk-btn nk-btn-color-white link-effect-4 float-right">Log In</button>

                                <div class="clearfix"></div>
                                <div class="nk-gap-1"></div>
                                <a class="nk-sign-form-lost-toggle float-right" href="#">Lost Password?</a>
                            </form>
                            <!-- END: Login Form -->

                            <!-- START: Lost Password Form -->
                            <form class="nk-sign-form-lost" action="#">
                                <input class="form-control" type="text" placeholder="Username or Email">
                                <div class="nk-gap-2"></div>

                                <button class="nk-btn nk-btn-color-white link-effect-4 float-right">Get New Password</button>
                            </form>
                            <!-- END: Lost Password Form -->

                            <!-- START: Register Form -->
                            <form class="nk-sign-form-register" action="#">
                                <input class="form-control" type="text" placeholder="Username">
                                <div class="nk-gap-2"></div>

                                <input class="form-control" type="email" placeholder="Email">
                                <div class="nk-gap-2"></div>

                                <div class="float-left">A password will be emailed to you.</div>
                                <button class="nk-btn nk-btn-color-white link-effect-4 float-right">Register</button>
                            </form>
                            <!-- END: Register Form -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="nk-gap-5"></div>
        </div>
        <!-- END: Sign Form -->




        <?php include'./Scripts.php' ?>



<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/jquery-ui.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/aos.js"></script>

<script src="js/main.js"></script>
<script>
    $(document).ready(function () {

        filter_data();
        $('#search-form').on('submit', function(e) {
        e.preventDefault();
        filter_data(); 
    });

        function filter_data()
        {
            $('.filter_data').html('<div id="loading" style="" ></div>');
            var action = 'fetch_data';
            var minimum_price = $('#hidden_minimum_price').val();
            var maximum_price = $('#hidden_maximum_price').val();
            var brand = get_filter('brand');
            var category = get_filter('category');
            var search = $('#search-input').val();

            $.ajax({
                url: "fetch_data.php",
                method: "POST",
                data: {action: action,
                    minimum_price: minimum_price,
                    maximum_price: maximum_price,
                    brand: brand,
                    category: category,
                    search: search},
                success: function (data) {
                    $('.filter_data').html(data);
                }
            });
        }

        function get_filter(class_name)
        {
            var filter = [];
            $('.' + class_name + ':checked').each(function () {
                filter.push($(this).val());
            });
            return filter;
        }

        $('.common_selector').click(function () {
            filter_data();
        });

        $('#slider-range').slider({
            range: true,
            min: 100,
            max: 300000,
            values: [100, 300000],
            step: 100,
            stop: function (event, ui)
            {
                $('#price_show').html(ui.values[0] + ' - ' + ui.values[1]);
                $('#hidden_minimum_price').val(ui.values[0]);
                $('#hidden_maximum_price').val(ui.values[1]);
                filter_data();
            }
        });
 
    });
</script>
    </body>
</html>
