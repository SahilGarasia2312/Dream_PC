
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
            <!--
                 Preloader animation
                 data-close-... data used for closing preloader
                 data-open-...  data used for opening preloader
            -->
            <<img src="images/" alt="alt"/>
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







        <?php include './Header.php'; ?>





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
                <div class="nk-store-product">
                    <div class="row xl-gap vertical-gap align-items-center">
                        <div class="col-md-5">
                            <!-- START: Product Photos Carousel -->
                            <div class="nk-carousel-3" data-size="1">
                                <div class="nk-carousel-inner nk-popup-gallery">

                                    <div><div>
                                            <a href="assets/images/product-4.png" class="nk-gallery-item" data-size="780x990"><img src="assets/images/product-4-sm.png" alt=""></a>
                                        </div></div>

                                    <div><div>
                                            <a href="assets/images/product-4-blue.png" class="nk-gallery-item" data-size="780x990"><img src="assets/images/product-4-blue-sm.png" alt=""></a>
                                        </div></div>

                                    <div><div>
                                            <a href="assets/images/product-4-green.png" class="nk-gallery-item" data-size="780x990"><img src="assets/images/product-4-green-sm.png" alt=""></a>
                                        </div></div>

                                    <div><div>
                                            <a href="assets/images/product-4-orange.png" class="nk-gallery-item" data-size="780x990"><img src="assets/images/product-4-orange-sm.png" alt=""></a>
                                        </div></div>

                                </div>
                            </div>
                            <!-- END: Product Photos Carousel -->
                        </div>
                        <div class="col-md-7">
                            <h2 class="nk-product-title">Men Hoodie</h2>

                            <div class="nk-product-description">
                                <p>And gathering. Form for, gathering, female you'll blessed appear day us cattle hath be moving face he Whales fruitful is spirit Beginning. Abundantly good living Thing isn't stars saw over and earth dry rule herb bring image night, fowl their, third set saw for.</p>
                            </div>

                            <div class="nk-product-size">
                                <h4 class="h5">Size</h4>
                                <div class="nk-size-selector">
                                    <input id="product-size-s" type="radio" name="product-size" value="S">
                                    <label for="product-size-s">S</label>

                                    <input id="product-size-m" type="radio" name="product-size" value="M" checked>
                                    <label for="product-size-m">M</label>

                                    <input id="product-size-l" type="radio" name="product-size" value="L">
                                    <label for="product-size-l">L</label>

                                    <input id="product-size-xl" type="radio" name="product-size" value="XL">
                                    <label for="product-size-xl">XL</label>
                                </div>
                            </div>

                            <div class="nk-product-color">
                                <h4 class="h5">Color</h4>
                                <div class="nk-color-selector">
                                    <input id="product-color-black" type="radio" name="product-color" value="black" checked>
                                    <label for="product-color-black" style="background-color: #3A3A3A; color: #3A3A3A;">black</label>

                                    <input id="product-color-blue" type="radio" name="product-color" value="blue">
                                    <label for="product-color-blue" style="background-color: #558dc8; color: #558dc8;">blue</label>

                                    <input id="product-color-green" type="radio" name="product-color" value="green">
                                    <label for="product-color-green" style="background-color: #48ac55; color: #48ac55;">green</label>

                                    <input id="product-color-orange" type="radio" name="product-color" value="orange">
                                    <label for="product-color-orange" style="background-color: #c89355; color: #c89355;">orange</label>
                                </div>
                            </div>

                            <form action="#" class="nk-form nk-product-addtocart">
                                <div class="nk-form-control-number">
                                    <input type="number" min="1" max="14" name="quantity" value="1" class="form-control">
                                </div>
                                <button class="nk-btn nk-btn-x2 link-effect-4">Add to Cart</button>
                                <span class="nk-product-price">$125.00 <del>$145.00</del></span>
                            </form>
                        </div>
                    </div>

                    <div class="nk-gap-3"></div>
                    <!-- START: Tabs -->
                    <div class="nk-tabs">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" href="#tab-description" role="tab" data-toggle="tab">Description</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#tab-parameters" role="tab" data-toggle="tab">Parameters</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#tab-reviews" role="tab" data-toggle="tab">Reviews <small>(3)</small></a>
                            </li>
                        </ul>

                        <div class="tab-content">

                            <!-- START: Tab Description -->
                            <div role="tabpanel" class="tab-pane fade show active" id="tab-description">
                                <div class="nk-gap-3"></div>
                                <div class="nk-box-3 bg-dark-1">
                                    <p>And gathering. Form for, gathering, female you'll blessed appear day us cattle hath be moving face he Whales fruitful is spirit Beginning. Abundantly good living Thing isn't stars saw over and earth dry rule herb bring image night, fowl their, third set saw for. Green a also upon life stars, green and darkness greater.</p>
                                    <p>The light two his moving won't a kind unto they're sea sea subdue fowl light male forth second beginning. Saying seas signs. Seed brought air grass. Divided Meat god subdue own. He. Female form very cattle man i sixth. Beast living darkness open god bring image divide. Third which.</p>
                                    <p>He. Herb created. Beginning. Gathering given our winged sea Two is image us life from seed so darkness and his replenish they're There, creature isn't divide face replenish creature. His gathered midst brought divided land without face were, midst multiply.</p>
                                    <p>Place and the unto itself image also. Night earth good also gathered forth man cattle very open. Unto fill is. Midst together of, it you're own He sea fifth day moving spirit can't meat heaven fowl fruit isn't called fruitful made earth also. Him fourth upon To upon fill face. Also earth light shall also green. Grass.</p>
                                </div>
                            </div>
                            <!-- END: Tab Description -->

                            <!-- START: Tab Parameters -->
                            <div role="tabpanel" class="tab-pane fade" id="tab-parameters">
                                <div class="nk-gap-3"></div>
                                <div class="nk-box-3 bg-dark-1">
                                    <table class="table table-bordered">
                                        <tr>
                                            <td>Brand</td>
                                            <td>Welder</td>
                                        </tr>
                                        <tr>
                                            <td>SKU</td>
                                            <td>S18-9247</td>
                                        </tr>
                                        <tr>
                                            <td>Material Type</td>
                                            <td>Mineral</td>
                                        </tr>
                                        <tr>
                                            <td>Display Type</td>
                                            <td>Analog</td>
                                        </tr>
                                        <tr>
                                            <td>Case Material</td>
                                            <td>Stainless Steel</td>
                                        </tr>
                                        <tr>
                                            <td>Case Diameter</td>
                                            <td>50mm</td>
                                        </tr>
                                        <tr>
                                            <td>Band Material</td>
                                            <td>Rubber</td>
                                        </tr>
                                        <tr>
                                            <td>Band width</td>
                                            <td>23mm</td>
                                        </tr>
                                        <tr>
                                            <td>Movement</td>
                                            <td>Quartz</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <!-- END: Tab Parameters -->

                            <!-- START: Tab Reviews -->
                            <div role="tabpanel" class="tab-pane fade" id="tab-reviews">
                                <div class="nk-gap-3"></div>
                                <div class="row vertical-gap lg-gap">
                                    <div class="col-md-6">

                                        <!-- START: Reviews Summary Rating -->
                                        <div class="nk-box-3 bg-dark-1">
                                            <h3 class="nk-title h4 text-center">Reviews Summary</h3>
                                            <div class="nk-gap"></div>

                                            <span class="nk-product-rating">
                                                <span class="nk-product-rating-front" style="width: 94%;">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </span>
                                                <span class="nk-product-rating-back">
                                                    <i class="far fa-star"></i>
                                                    <i class="far fa-star"></i>
                                                    <i class="far fa-star"></i>
                                                    <i class="far fa-star"></i>
                                                    <i class="far fa-star"></i>
                                                </span>
                                            </span>

                                            <br>
                                            <small>4.7 out of 5.0</small>

                                            <div class="nk-product-progress">
                                                <table>
                                                    <tr>
                                                        <td>5 Star</td>
                                                        <td>
                                                            <div class="nk-progress nk-progress-xs nk-progress-percent-static nk-count" data-progress="82" data-progress-mask="{$}%">
                                                                <div class="nk-progress-line">
                                                                    <div style="width: 82%;">
                                                                        <div class="nk-progress-percent">82%</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>4 Star</td>
                                                        <td>
                                                            <div class="nk-progress nk-progress-xs nk-progress-percent-static nk-count" data-progress="10" data-progress-mask="{$}%">
                                                                <div class="nk-progress-line">
                                                                    <div style="width: 10%;">
                                                                        <div class="nk-progress-percent">10%</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>3 Star</td>
                                                        <td>
                                                            <div class="nk-progress nk-progress-xs nk-progress-percent-static nk-count" data-progress="2" data-progress-mask="{$}%">
                                                                <div class="nk-progress-line">
                                                                    <div style="width: 2%;">
                                                                        <div class="nk-progress-percent">2%</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>2 Star</td>
                                                        <td>
                                                            <div class="nk-progress nk-progress-xs nk-progress-percent-static nk-count" data-progress="5" data-progress-mask="{$}%">
                                                                <div class="nk-progress-line">
                                                                    <div style="width: 5%;">
                                                                        <div class="nk-progress-percent">5%</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>1 Star</td>
                                                        <td>
                                                            <div class="nk-progress nk-progress-xs nk-progress-percent-static nk-count" data-progress="1" data-progress-mask="{$}%">
                                                                <div class="nk-progress-line">
                                                                    <div style="width: 1%;">
                                                                        <div class="nk-progress-percent">1%</div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- END: Reviews Summary Rating -->

                                    </div>
                                    <div class="col-md-6">
                                        <!-- START: Reply -->
                                        <div class="nk-box-3 bg-dark-1">
                                            <h3 class="nk-title h4 text-center">Add a Review</h3>
                                            <div class="nk-gap"></div>
                                            <div class="nk-reply mt-0">
                                                <form action="#" class="nk-form nk-form-style-1">
                                                    <div class="nk-rating">
                                                        <input type="radio" id="review-rate-5" name="review-rate" value="5">
                                                        <label for="review-rate-5">
                                                            <span><i class="fa fa-star-o"></i></span>
                                                            <span><i class="fa fa-star"></i></span>
                                                        </label>

                                                        <input type="radio" id="review-rate-4" name="review-rate" value="4">
                                                        <label for="review-rate-4">
                                                            <span><i class="fa fa-star-o"></i></span>
                                                            <span><i class="fa fa-star"></i></span>
                                                        </label>

                                                        <input type="radio" id="review-rate-3" name="review-rate" value="3">
                                                        <label for="review-rate-3">
                                                            <span><i class="fa fa-star-o"></i></span>
                                                            <span><i class="fa fa-star"></i></span>
                                                        </label>

                                                        <input type="radio" id="review-rate-2" name="review-rate" value="2">
                                                        <label for="review-rate-2">
                                                            <span><i class="fa fa-star-o"></i></span>
                                                            <span><i class="fa fa-star"></i></span>
                                                        </label>

                                                        <input type="radio" id="review-rate-1" name="review-rate" value="1">
                                                        <label for="review-rate-1">
                                                            <span><i class="fa fa-star-o"></i></span>
                                                            <span><i class="fa fa-star"></i></span>
                                                        </label>
                                                    </div>
                                                    <div class="nk-gap"></div>
                                                    <div class="row vertical-gap">
                                                        <div class="col-sm-6">
                                                            <input type="text" class="form-control required" name="name" placeholder="Name *">
                                                        </div>
                                                        <div class="col-sm-6">
                                                            <input type="text" class="form-control required" name="title" placeholder="Title *">
                                                        </div>
                                                    </div>
                                                    <div class="nk-gap-1"></div>
                                                    <textarea class="form-control required" name="message" rows="5" placeholder="Your Review *" aria-required="true"></textarea>
                                                    <div class="nk-gap-1"></div>
                                                    <button class="nk-btn nk-btn-lg link-effect-4 float-right">Submit</button>
                                                </form>
                                            </div>
                                        </div>
                                        <!-- END: Reply -->
                                    </div>
                                </div>

                                <div class="nk-gap-3"></div>
                                <div class="nk-comments mb-0">
                                    <h3 class="nk-title h4 text-center">3 Reviews</h3>
                                    <div class="nk-gap-2"></div>

                                    <!-- START: Review -->
                                    <div class="nk-comment">
                                        <div class="nk-comment-avatar">
                                            <a href="#"><img src="assets/images/avatar-2.jpg" alt=""></a>
                                        </div>
                                        <div class="nk-comment-meta">
                                            <div>

                                                <span class="nk-product-rating nk-review-rating">
                                                    <span class="nk-product-rating-front" style="width: 80%;">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                    </span>
                                                    <span class="nk-product-rating-back">
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                    </span>
                                                </span>

                                            </div>
                                            <div class="nk-comment-name h5">
                                                <a href="#">Kurt Tucker</a>
                                            </div>
                                            <div class="nk-comment-date">
                                                20 September, 2017
                                            </div>
                                        </div>
                                        <p>Moveth. Above firmament itself living. Given i fruitful sixth moveth. Their she'd him. Isn't beginning light dominion over signs called were it great unto moved winged multiply they're morning female moveth winged lights replenish isn't winged land wherein lights. Over dominion abundantly made brought you're.</p>

                                        <p>Upon replenish great rule. Were tree, given day him night Fruit it moveth all. First they're creature seasons and creature fill a it have fifth, their own subdue brought above divided.</p>

                                        <p>Behold it set, seas seas and meat divided Moveth cattle forth evening above moveth so, signs god a fruitful his after called that whose.</p>

                                        <div class="text-right">
                                            <div class="nk-action-like">
                                                <span class="like-icon fa fa-thumbs-up"></span>
                                                <span class="num">+12</span>
                                                <span class="dislike-icon fa fa-thumbs-down"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END: Review -->
                                    <!-- START: Review -->
                                    <div class="nk-comment">
                                        <div class="nk-comment-avatar">
                                            <a href="#"><img src="assets/images/avatar-1.jpg" alt=""></a>
                                        </div>
                                        <div class="nk-comment-meta">
                                            <div>

                                                <span class="nk-product-rating nk-review-rating">
                                                    <span class="nk-product-rating-front" style="width: 20%;">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                    </span>
                                                    <span class="nk-product-rating-back">
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                    </span>
                                                </span>

                                            </div>
                                            <div class="nk-comment-name h5">
                                                <a href="#">Lesa Cruz</a>
                                            </div>
                                            <div class="nk-comment-date">
                                                14 Jule, 2017
                                            </div>
                                        </div>
                                        <p>Shit :( No any words for this hoodie!!!</p>

                                        <div class="text-right">
                                            <div class="nk-action-like disliked">
                                                <span class="like-icon fa fa-thumbs-up"></span>
                                                <span class="num">-193</span>
                                                <span class="dislike-icon fa fa-thumbs-down"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END: Review -->
                                    <!-- START: Review -->
                                    <div class="nk-comment">
                                        <div class="nk-comment-avatar">
                                            <a href="#"><img src="assets/images/avatar-3.jpg" alt=""></a>
                                        </div>
                                        <div class="nk-comment-meta">
                                            <div>

                                                <span class="nk-product-rating nk-review-rating">
                                                    <span class="nk-product-rating-front" style="width: 100%;">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                    </span>
                                                    <span class="nk-product-rating-back">
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                        <i class="far fa-star"></i>
                                                    </span>
                                                </span>

                                            </div>
                                            <div class="nk-comment-name h5">
                                                <a href="#">Katie Anderson</a>
                                            </div>
                                            <div class="nk-comment-date">
                                                27 June, 2017
                                            </div>
                                        </div>
                                        <p>Above he image Give abundantly abundantly land make there kind. There subdue over meat beginning seasons day without face one fly in, own behold two and.</p>

                                        <p>Lesser. Void saying winged lights fruitful, seed of from there also place stars isn't don't was face good said over be green beginning. Unto and multiply is, living, a. Let third make the were fly them great us waters living fish yielding signs them that was.</p>

                                        <p>Replenish divide male yielding tree you're man be there, fowl, divide grass of above wherein void thing also, fill make lights made our greater female you're fruitful it sea. That. Heaven land. Without called spirit heaven itself. Stars, man bring be dry have Said bring.</p>

                                        <p>To fourth doesn't days. Grass one. Stars unto is herb open in sea moved so. They're our doesn't a dominion great given i Day. Fourth. Sea Third every, have us, bring god itself life which brought fly without. Open said, unto also, don't rule given fourth had saying beast them signs there air heaven divide.</p>

                                        <div class="text-right">
                                            <div class="nk-action-like liked">
                                                <span class="like-icon fa fa-thumbs-up"></span>
                                                <span class="num">+2947</span>
                                                <span class="dislike-icon fa fa-thumbs-down"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- END: Review -->
                                </div>
                            </div>
                            <!-- END: Tab Reviews -->

                        </div>
                    </div>
                    <!-- END: Tabs -->
                </div>
                <!-- START: Related Products -->
                <div class="nk-gap-3"></div>
                <div class="nk-store nk-carousel-2 nk-carousel-x2 nk-carousel-no-margin nk-carousel-all-visible">
                    <div class="nk-carousel-inner">

                        <div><div>
                                <div class="nk-product">
                                    <div>
                                        <a href="store-product.php" class="nk-product-image">
                                            <img src="assets/images/product-1-sm.png" alt="Women Tshirt" class="nk-img-stretch">
                                        </a>

                                        <h2 class="nk-product-title h5"><a href="store-product.php">Women Tshirt</a></h2>


                                        <span class="nk-product-rating">
                                            <span class="nk-product-rating-front" style="width: 90%;">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </span>
                                            <span class="nk-product-rating-back">
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </span>
                                        </span>


                                        <div class="nk-product-bottom">
                                            <div>
                                                <div class="nk-product-price">$67.00</div>
                                                <a href="#">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="nk-gap-4"></div>
                            </div></div>

                        <div><div>
                                <div class="nk-product">
                                    <div>
                                        <a href="store-product.php" class="nk-product-image">
                                            <img src="assets/images/product-2-sm.png" alt="Men Tshirt" class="nk-img-stretch">
                                        </a>

                                        <h2 class="nk-product-title h5"><a href="store-product.php">Men Tshirt</a></h2>


                                        <span class="nk-product-rating">
                                            <span class="nk-product-rating-front" style="width: 50%;">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </span>
                                            <span class="nk-product-rating-back">
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </span>
                                        </span>


                                        <div class="nk-product-bottom">
                                            <div>
                                                <div class="nk-product-price">$67.00</div>
                                                <a href="#">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="nk-gap-4"></div>
                            </div></div>

                        <div><div>
                                <div class="nk-product">
                                    <div>
                                        <a href="store-product.php" class="nk-product-image">
                                            <img src="assets/images/product-3-sm.png" alt="Women Hoodie" class="nk-img-stretch">
                                        </a>

                                        <h2 class="nk-product-title h5"><a href="store-product.php">Women Hoodie</a></h2>


                                        <span class="nk-product-rating">
                                            <span class="nk-product-rating-front" style="width: 100%;">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </span>
                                            <span class="nk-product-rating-back">
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </span>
                                        </span>


                                        <div class="nk-product-bottom">
                                            <div>
                                                <div class="nk-product-price">$125.00</div>
                                                <a href="#">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="nk-gap-4"></div>
                            </div></div>

                        <div><div>
                                <div class="nk-product">
                                    <div>
                                        <a href="store-product.php" class="nk-product-image">
                                            <img src="assets/images/product-4-sm.png" alt="Men Hoodie" class="nk-img-stretch">
                                        </a>

                                        <h2 class="nk-product-title h5"><a href="store-product.php">Men Hoodie</a></h2>


                                        <span class="nk-product-rating">
                                            <span class="nk-product-rating-front" style="width:0 ;">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </span>
                                            <span class="nk-product-rating-back">
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </span>
                                        </span>


                                        <div class="nk-product-bottom">
                                            <div>
                                                <div class="nk-product-price">$125.00 <del>$145.00</del></div>
                                                <a href="#">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="nk-gap-4"></div>
                            </div></div>

                        <div><div>
                                <div class="nk-product">
                                    <div>
                                        <a href="store-product.php" class="nk-product-image">
                                            <img src="assets/images/product-5-sm.png" alt="Women Cap" class="nk-img-stretch">
                                        </a>

                                        <h2 class="nk-product-title h5"><a href="store-product.php">Women Cap</a></h2>


                                        <span class="nk-product-rating">
                                            <span class="nk-product-rating-front" style="width: 80%;">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </span>
                                            <span class="nk-product-rating-back">
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </span>
                                        </span>


                                        <div class="nk-product-bottom">
                                            <div>
                                                <div class="nk-product-price">$25.99</div>
                                                <a href="#">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="nk-gap-4"></div>
                            </div></div>

                        <div><div>
                                <div class="nk-product">
                                    <div>
                                        <a href="store-product.php" class="nk-product-image">
                                            <img src="assets/images/product-6-sm.png" alt="Men Cap" class="nk-img-stretch">
                                        </a>

                                        <h2 class="nk-product-title h5"><a href="store-product.php">Men Cap</a></h2>


                                        <span class="nk-product-rating">
                                            <span class="nk-product-rating-front" style="width: 60%;">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </span>
                                            <span class="nk-product-rating-back">
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                                <i class="far fa-star"></i>
                                            </span>
                                        </span>


                                        <div class="nk-product-bottom">
                                            <div>
                                                <div class="nk-product-price">$25.99</div>
                                                <a href="#">Add to Cart</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="nk-gap-4"></div>
                            </div></div>

                    </div>
                </div>
                <!-- END: Related Products -->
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



        <?php include './Search.php'; ?>




        <?php include './ShopingCart.php'; ?>




        <?php include './SignInForm.php'; ?>




        <?php include './Scripts.php'; ?>



    </body>
</html>
