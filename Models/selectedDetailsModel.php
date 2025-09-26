 
<!-- START: Pricing Tables 3 -->
<div   id="selectedDetailsModel" class=" container modal nk-modal fade" tabindex="-1" role="dialog" aria-labelledby="selectedDetailsModel" aria-hidden="true">
    <div class="nk-gap-4"></div>
    <div class="row vertical-gap align-items-center">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="col-md-12">
                    <div class="nk-pricing bg-main-1 text-black">
                        <h3 class="nk-pricing-title">Customization Details
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span class="ion-android-close"></span>
                            </button></h3>

                        <div class="nk-pricing-price">
                            <span class="nk-pricing-title">Total Price : </span>

                            <span class="nk-pricing-currency">₹</span> 
                            <?php
                            if (isset($_SESSION['Total_Price'])) {



                                $_SESSION['Total_Price'] = $_SESSION['price_processor'] + $_SESSION['price_motherboard'] + $_SESSION['price_storage'] + $_SESSION['price_coolingfan'] + $_SESSION['price_graphicscard'] + $_SESSION['price_cabinet'] + $_SESSION['price_psu'] + $_SESSION['price_ram'];

                                echo $_SESSION['Total_Price'];
                            } else {
                                $_SESSION['Total_Price'] = 0;
                            }
                            ?> 
                        </div>
                        <?php
                        $selected_processor_id = $_SESSION['selected_processor_id'];
                        $storage = $_GET['storage'];
                        $ram = $_GET['ram'];
                        $psu = $_GET['psu'];
                        $motherboard = $_GET['motherboard'];
                        $graphicscard = $_GET['graphicscard'];
                        $coolingfan = $_GET['coolingfan'];
                        $cabinet = $_GET['cabinet'];
                        $processor = $_GET['processor'];
                        
                        $select_query1 = "SELECT `ProductID`, `ProductName`,`ProductDescription`,`Price` FROM `product` WHERE `ProductID`= $processor; ";
                        $result_query1 = mysqli_query($conn, $select_query1);
                        $row1 = mysqli_fetch_assoc($result_query1);
                        $price_processor = $row1['Price'];

                        $select_query2 = "SELECT `ProductID`, `ProductName`,`ProductDescription`,`Price` FROM `product` WHERE `ProductID`= $motherboard; ";
                        $result_query2 = mysqli_query($conn, $select_query2);
                        $row2 = mysqli_fetch_assoc($result_query2);
                        $price_motherboard = $row2['Price'];

                        $select_query3 = "SELECT `ProductID`, `ProductName`,`ProductDescription`,`Price` FROM `product` WHERE `ProductID`= $storage; ";
                        $result_query3 = mysqli_query($conn, $select_query3);
                        $row3 = mysqli_fetch_assoc($result_query3);
                        $price_storage = $row3['Price'];

                        $select_query4 = "SELECT `ProductID`, `ProductName`,`ProductDescription`,`Price` FROM `product` WHERE `ProductID`= $coolingfan; ";
                        $result_query4 = mysqli_query($conn, $select_query4);
                        $row4 = mysqli_fetch_assoc($result_query4);
                        $price_coolingfan = $row4['Price'];

                        $select_query5 = "SELECT `ProductID`, `ProductName`,`ProductDescription`,`Price` FROM `product` WHERE `ProductID`= $graphicscard; ";
                        $result_query5 = mysqli_query($conn, $select_query5);
                        $row5 = mysqli_fetch_assoc($result_query5);
                        $price_graphicscard = $row5['Price'];

                            $select_query6 = "SELECT `ProductID`, `ProductName`,`ProductDescription`,`Price` FROM `product` WHERE `ProductID`= $cabinet; ";
                        $result_query6 = mysqli_query($conn, $select_query6);
                        $row6 = mysqli_fetch_assoc($result_query6);
                        $price_cabinet = $row6['Price'];

                        $select_query7 = "SELECT `ProductID`, `ProductName`,`ProductDescription`,`Price` FROM `product` WHERE `ProductID`= $psu; ";
                        $result_query7 = mysqli_query($conn, $select_query7);
                        $row7 = mysqli_fetch_assoc($result_query7);
                        $price_psu = $row7['Price'];

                        $select_query8 = "SELECT `ProductID`, `ProductName`,`ProductDescription`,`Price` FROM `product` WHERE `ProductID`= $ram; ";
                        $result_query8 = mysqli_query($conn, $select_query8);
                        $row8 = mysqli_fetch_assoc($result_query8);
                        $price_ram = $row8['Price'];

                        if (!isset($_SESSION['price_processor']) &&
                                isset($_SESSION['price_motherboard']) &&
                                isset($_SESSION['price_storage']) &&
                                isset($_SESSION['price_coolingfan']) &&
                                isset($_SESSION['price_graphicscard']) &&
                                isset($_SESSION['price_cabinet']) &&
                                isset($_SESSION['price_psu']) &&
                                isset($_SESSION['price_ram'])
                        ) {
//                         {
//                            unset($_SESSION['price_processor']);
//                            unset($_SESSION['price_motherboard']);
//                            unset($_SESSION['price_storage']);
//                            unset($_SESSION['price_coolingfan']);
//                            unset($_SESSION['price_graphicscard']);
//                            unset($_SESSION['price_cabinet']);
//                            unset($_SESSION['price_psu']);
//                            unset($_SESSION['price_ram']);
//                        } else 

                            $_SESSION['price_processor'] = $row1['Price'];
                            $_SESSION['price_motherboard'] = $row2['Price'];
                            $_SESSION['price_storage'] = $row3['Price'];
                            $_SESSION['price_coolingfan'] = $row4['Price'];
                            $_SESSION['price_graphicscard'] = $row5['Price'];
                            $_SESSION['price_cabinet'] = $row6['Price'];
                            $_SESSION['price_psu'] = $row7['Price'];
                            $_SESSION['price_ram'] = $row8['Price'];
                        }
                        ?>

                        <ul class="nk-pricing-features">

                            <li><?php
                                echo '<h4>Processor</h4>' . $row1['ProductDescription'];
                                ?>
                            </li>
                            <li><?php
                                echo '<h4>Motherboard</h4>' . $row2['ProductDescription'];
                                ?>
                            </li>
                            <li><?php
                                echo '<h4>Storage</h4>' . $row3['ProductDescription'];
                                ?>
                            </li>
                            <li><?php
                                echo '<h4>Cooling Fan</h4>' . $row4['ProductDescription'];
                                ?>
                            </li>
                            <li><?php
                                echo '<h4>Graphics Card</h4>' . $row5['ProductDescription'];
                                ?>
                            </li>
                            <li><?php
                                echo '<h4>Cabinet</h4>' . $row6['ProductDescription'];
                                ?>
                            </li>
                            <li><?php
                                echo '<h4>Power Supply Unit</h4>' . $row7['ProductDescription'];
                                ?>
                            </li>
                            <li><?php
                                echo '<h4>Random Access Memory</h4>' . $row8['ProductDescription'];
                                ?>
                            </li>
                        </ul>

                    </div>
                    <div class="nk-pricing-button">
                        <a href="#" class="nk-btn nk-btn-block nk-btn-lg link-effect-4">Purchase</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="nk-gap-4"></div>
    <div class="nk-gap-4"></div>
</div>
<!-- END: Pricing Tables 3 -->