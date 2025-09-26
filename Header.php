<header class="nk-header nk-header-opaque">





    <!--
        START: Navbar

        Additional Classes:
            .nk-navbar-sticky
            .nk-navbar-transparent
            .nk-navbar-autohide
            .nk-navbar-light
            .nk-navbar-no-link-effect
    -->
    <nav class="nk-navbar nk-navbar-top nk-navbar-sticky nk-navbar-transparent nk-navbar-autohide">
        <div class="container">
            <div class="nk-nav-table">

                <a href="index.php" class="nk-nav-logo">
                    <img src="assets/images/logo.png" alt=""  width="100">
                </a>


                <ul class="nk-nav nk-nav-right d-none d-lg-block" data-nav-mobile="#nk-nav-mobile">
                    <li class="active  nk-drop-item">
                        <a href="index.php">
                            Home</a>
                        <ul class="dropdown">

                        </ul>
                    </li>
                    <li class="active  nk-drop-item">
                        <a href="page-contact.php">
                            Customization</a><ul class="dropdown">

                        </ul>
                    </li>

                    <?php if (isset($_SESSION['userId'])) {?><li class="active  nk-drop-item">
                       
                        <a href="Profile.php">
                            Profile</a>
                        <ul class="dropdown">
                            <li class="link-effect-1">
                                <a href="Profile.php">
                                    Profile</a>
                            </li>
                            <li class="link-effect-1">
                                <a href="Profile-updatebasicdetails.php">
                                    Update Basic Details</a>
                            </li>

                            <li class="link-effect-1">
                                <a href="Profile-updatepassword.php">
                                    Update Password</a>
                            </li>
                            <li class="link-effect-1">
                                <a href="Profile-forgotpassword.php">
                                    Forgot Password</a>
                            </li>


                            <li class="link-effect-1">
                                <a href="logout.php">
                                    Log Out</a>
                            </li>

                        </ul>
                       
                    </li>
 <?php }   ?>
                    <li class="active  nk-drop-item">
                        <a href="products.php">
                            Store</a><ul class="dropdown">


<!--                            <li class="  ">
                                <a href="store-checkout.php">
                                    Checkout</a>
                            </li><li class="  ">
                                <a href="store-account.php">
                                    Account</a>
                            </li>-->
                        </ul>
                    </li>
                </ul>

                <ul class="nk-nav nk-nav-right nk-nav-icons">

                    <li class="single-icon d-lg-none">
                        <a href="#" class="no-link-effect" data-nav-toggle="#nk-nav-mobile">
                            <span class="nk-icon-burger">
                                <span class="nk-t-1"></span>
                                <span class="nk-t-2"></span>
                                <span class="nk-t-3"></span>
                            </span>
                        </a>
                    </li>



                     <div class="search-box">
    
  <button class="btn-search" id="searchBtn"><i class="fas fa-search"></i></button>
    <button class="btn-mic" id="micBtn"><i class="fas fa-microphone"></i></button>
  <input type="text" class="input-search" placeholder="Type to Search..." id="searchInput">
  
</div>
                    <li class="">
                        <span class="input-group search-box">
                          <form action="search.php" id="search-form">
    <fieldset class="form-group nk-search-field">
        <input type="text" class="form-control" id="search-input" placeholder="Search..." name="s">
        <button type="submit" id="submit" style="display: none;"></button>
    </fieldset>
</form>


                        </span>
                    </li>
                    

                    <li class="single-icon microphone-box">
                        <a href="#" class="no-link-effect">
                            <span class="microphone-icon" onclick="" ></span>
                            <button class="microphone-icon-close nk-btn nk-btn-xs nk-btn-color-white link-effect-4" id="voiceSearchBtn" style="display: none;" onclick=""><i class="fa fa-microphone"></i></button>
                        </a>
                    </li>
 


                    <li class="single-icon">
                        <a href="cart.php" class="link-effect-1">
                            <span class="nk-icon-toggle">
                                <span class="nk-icon-toggle-front">
                                    <span class="ion-android-cart"></span>

                                </span>
                                <span class="nk-icon-toggle-back">
                                    <span class="nk-icon-close"></span>
                                </span>
                            </span>
                        </a>
                    </li>

<?php if (!isset($_SESSION['userId'])) {?>
                    <li class="single-icon">
                        
                        <a href="#" class="nk-sign-toggle no-link-effect">
                            <span class="nk-icon-toggle">
                                <span class="nk-icon-toggle-front">
                                    <span class="fa fa-sign-in"></span>
                                </span>
                                <span class="nk-icon-toggle-back">
                                    <span class="nk-icon-close"></span>
                                </span>
                            </span>
                        </a>
                      
                    </li>
                      <?php }   ?>





                </ul>


            </div>
        </div>
    </nav>
    <!-- END: Navbar -->
    <script>
        function expandSearch() {
        const searchBox = document.querySelector('.search-box');
        searchBox.classList.add('search-box-expanded');
        const searchIcon = document.querySelector('.search-icon');
        searchIcon.style.display = 'none';
        const searchIconClose = document.querySelector('.search-icon-close');
        searchIconClose.style.display = 'block';
        toggleMic();
        }

        function collapseSearch() {
        const searchBox = document.querySelector('.search-box');
        searchBox.classList.remove('search-box-expanded');
        const searchIcon = document.querySelector('.search-icon');
        searchIcon.style.display = 'block';
        const searchIconClose = document.querySelector('.search-icon-close');
        searchIconClose.style.display = 'none';
        
        toggleMicup();
        
        }
 
        function toggleMic() {
        
            const microphoneBox = document.querySelector('.microphone-box');
            microphoneBox.classList.toggle('microphone-expanded');

           
            const microphoneIconClose = document.querySelector('.microphone-icon-close');
            microphoneIconClose.style.display = 'block';

        }function toggleMicup() {
        
            const microphoneBox = document.querySelector('.microphone-box');
            microphoneBox.classList.toggle('microphone-expanded');

            const microphoneIcon = document.querySelector('.microphone-icon');
            microphoneIcon.style.display = 'none'

             
        }
       
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        const startButton = document.getElementById('voiceSearchBtn');
        const outputText = document.getElementById('searchInput');
        const recognition = new (window.SpeechRecognition || window.webkitSpeechRecognition || window.mozSpeechRecognition || window.msSpeechRecognition)();

        recognition.lang = 'en-US';
        recognition.lang = 'en-IN';


        recognition.onresult = (event) => {
            const result = event.results[0][0].transcript;
            outputText.value = result;
            $("#submit").trigger("click");            
        };


        startButton.addEventListener('click', () => {
            if (recognition.running) {
                recognition.stop();
            } else {
                recognition.start();
            }
        });
         </script>
    <!-- END: Search -->




    <!--
    START: Shopping Cart
    
    Additional Classes:
    .nk-cart-light
    -->


    <!-- END: Shopping Cart -->




    <!--
    START: Sign Form
    
    Additional Classes:
    .nk-sign-form-light
    -->
    <?php include './SignInForm.php'; ?>

    <!-- END: Sign Form -->




    <?php 
    include './ShopingCart.php'; ?>


<?php include './Scripts.php'; ?>
<?php include './fetch_data.php'; ?>


   

</header>