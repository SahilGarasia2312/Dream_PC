<!-- START: Modal -->
<div id="INTEl" class="modal nk-modal fade" tabindex="-1" role="dialog" aria-labelledby="INTEl" aria-hidden="true">
    <div class="nk-gap-3"></div>
    <div class="nk-gap-2"></div>

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title nk-title" id="INTEl">Choose Your Processor</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span class="ion-android-close"></span>
                </button>
            </div>
            <div class="modal-body">
                <div class="nk-gap-2"></div>
                <div class="container">
                    <div class="row">


                        <?php
                        global $conn;
                        $select_query = "SELECT * FROM `product` WHERE `BrandID` = 4; ";
                        $result_query = mysqli_query($conn, $select_query);
                        while ($row = mysqli_fetch_assoc($result_query)) {

                            echo'<div class="col-12 col-sm-6 col-md-4 col-lg-6">
                                        <div class="card custom-card">
                                            <img src="../DreamPcseller/product_images/' . $row['Product_Front_image'] . '" class="card-img-top" alt="Your Image">
                                            <div class="card-body">
                                                <h5 class="card-title">' . $row['ProductName'] . '</h5>
                                                <p class="card-text">' . $row['ProductDescription'] . '</p>
                                                <p class="card-text">' . $row['Price'] . '</p>

                                            </div>
                                        </div>
                                    </div>';
                         }
                        ?>


                    </div>
                </div>
            </div>
            <div class="modal-footer">
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>
<!-- END: Modal -->

<!-- START: Modal -->
<div id="RYZEN" class="modal nk-modal fade" tabindex="-1" role="dialog" aria-labelledby="RYZEN" aria-hidden="true">
    <div class="nk-gap-3"></div>
    <div class="nk-gap-2"></div>

    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title nk-title" id="RYZEN">Choose Your Processor</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span class="ion-android-close"></span>
                </button>
            </div>
            <div class="modal-body">
                <div class="nk-gap-2"></div>
                <div class="container">
                    <div class="row">


                        <?php
                        global $conn;
                        if (isset($_GET['processor'])) {
                             $selected_processor_id = $_GET['processor'];

                             $_SESSION['selected_processor_id'] = $selected_processor_id;
                        }
                        $select_query = "SELECT * FROM `product` WHERE `BrandID` = 11; ";
                        $result_query = mysqli_query($conn, $select_query);
                        while ($row = mysqli_fetch_assoc($result_query)) {

                            echo '<a href="?processor=' . $row['ProductID'] . '" onclick="alert(\'Selected\');">
    <div class="col-12 col-sm-6 col-md-4 col-lg-6">
        <div class="card custom-card">
            <img src="../DreamPcseller/product_images/' . $row['Product_Front_image'] . '" class="card-img-top" alt="Your Image">
            <div class="card-body">
                <h5 class="card-title">' . $row['ProductName'] . '</h5>
                <p class="card-text">' . $row['ProductDescription'] . '</p>
                <p class="card-text">' . $row['Price'] . '</p>
            </div>
        </div>
    </div>
</a>';
                        }
                        ?>


                    </div>
                </div>
            </div>
            <div class="modal-footer">
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>
<!-- END: Modal -->