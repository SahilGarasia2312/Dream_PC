
<?php

include 'databaseconnection.php';

function getproducts() {
    global $conn;
    $select_query = "SELECT * FROM product order by rand()"; //limit 0.9
    $result_query = mysqli_query($conn, $select_query);
    while ($row = mysqli_fetch_assoc($result_query)) {
        $product_id = $row['ProductID'];
        $product_name = $row['ProductName'];
        $product_description = $row['ProductDescription'];

        $product_image1 = $row['Product_Front_image'];
        $product_image2 = $row['Product_back_image'];
        $product_image3 = $row['Product_side_image'];
        $product_price = $row['Price'];
        echo "<div class='col-sm-6 col-lg-4'>

   <div class='nk-product' data-mouse-parallax-z='2'>
                                <div>
                                    <div class='nk-carousel-3' data-size='1' data-mouse-parallax-z='3'>
                                        <div class='nk-carousel-inner nk-popup-gallery'>

                                            <div><div>
                                                    <img class='nk-img-stretch ' src='C:\xampp\htdocs\DreamPcseller\product_images\agcpu1.jpg'  alt='$product_image1' width='400' height='508'>                          
</div></div>

                                            <div><div>
                                                    <img class='nk-img-stretch' src='../DreamPcseller/product_images/$product_image1'  alt='$product_image1'>
                                                </div></div>

                                            <div><div>
                                                    <img class='nk-img-stretch' src='/product_images/$product_image1' alt='$product_image1'>
                                                </div></div>

                                            <div><div>
                                                    <img class='nk-img-stretch' src='assets/images/product-1-orange-sm.png' alt='Women Tshirt'>
                                                </div></div>

                                        </div>
                                    </div>
                                   


                                    <span class='nk-product-rating'>
                                       
                                    </span>


                                    <div class='nk-product-bottom'>
                                       
                                    </div>
                                </div>
                            </div>
                            
    
</div>";
    }
}

function searchproduct() {
    global $conn;
    if (isset($_GET['search_data_product'])) {
        $search_data_value = $_GET['search'];
        $search_query = "select * from products where product_name like '%$search_data_value%'";
        $result_query = mysqli_query($conn, $search_query);
        $num_of_rows = mysqli_num_rows($result_query);
        if ($num_of_rows == 0) {
            echo "<h2 class='text-center text-danger'>Not Found... </h2>";
        }
//                                    $row = mysqli_fetch_assoc($result_query);
//                                    echo $row['product_name'];
        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['product_id'];
            $product_name = $row['product_name'];
            $product_description = $row['product_description'];
            $product_image1 = $row['product_image1'];
            $product_price = $row['price'];
            $brand_id = $row['brand_id'];
            $category_id = $row['category_id'];
            echo "<div class='col-sm-6 col-lg-4 mb-4' data-aos='fade-up'>
                                    <div class='block-4 text-center border'>
                                        <figure class='block-4-image'>
                                            <a href=''><img src='../seller/product_images/$product_image1' alt=$product_name class='img-fluid' height='100px' width='200px'></a>
                                        </figure>
                                        <div class='block-4-text p-4'>
                                            <h3><a href='single_product.php?product_id=$product_id'>$product_name</a></h3>
                                            <p class='mb-0'>$product_description</p>
                                            <p class='text-primary font-weight-bold'>Price : ₹$product_price/-</p>
                                        </div>
                                    </div>
                                </div>";
        }
    }
}

function view_products() {
    global $conn;

    //echo '&nbsp;&nbsp;&nbsp;&nbsp;'.$_GET['product_id'];
    if (isset($_GET['product_id'])) {
        $product_id = $_GET['product_id'];
        $select_query = "SELECT * FROM products where product_id=$product_id"; //limit 0.9
        $result_query = mysqli_query($conn, $select_query);
//                                    $row = mysqli_fetch_assoc($result_query);
//                                    echo $row['product_name'];
        while ($row = mysqli_fetch_assoc($result_query)) {
            $product_id = $row['product_id'];
            $product_name = $row['product_name'];
            $product_description = $row['product_description'];
            $product_image1 = $row['product_image1'];
            //$product_image2 = $row['product_image2'];
            //$product_image3 = $row['product_image3'];
            $product_price = $row['price'];
            $brand_id = $row['brand_id'];
            $category_id = $row['category_id'];
            echo "<div class='site-section'>
                <div class='container'>
                    <div class='row'>
                        <div class='col-md-6'>
                            <img src='../seller/product_images/$product_image1' alt='Image' class='img-fluid'>
                        </div>
                        <div class='col-md-6'>
                            <h2 class='text-black'>$product_name</h2>
                            <p></p>
                            <h4 class='mb-4'>$product_description</h4>
                            <p><strong class='text-primary h4'>Price : ₹$product_price/-</strong></p>
                            <div class='mb-5'>
                                <div class='input-group mb-3' style='max-width: 120px;'>
                                    <div class='input-group-prepend'>
                                        <button class='btn btn-outline-primary js-btn-minus' type='button'>&minus;</button>
                                    </div>
                                    <input type='text' class='form-control text-center' value='1' placeholder='' aria-label='Example text with button addon' aria-describedby='button-addon1'>
                                    <div class='input-group-append'>
                                        <button class='btn btn-outline-primary js-btn-plus' type='button'>&plus;</button>
                                    </div>
                                </div>

                            </div>
                            <p><a href='products.php?add_to_cart=$product_id' class='buy-now btn btn-sm btn-primary'>Add To Cart</a></p>
                            
                        </div>
                    </div>
                </div>
            </div>
";
        }
    }
}

function getIPAddress() {
    //whether ip is from the share internet  
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    //whether ip is from the proxy  
    elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
//whether ip is from the remote address  
    else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

//$ip = getIPAddress();  
//echo 'User Real IP Address - '.$ip;  


function cart() {
    if (isset($_GET['add_to_cart'])) {
        global $conn;
        $get_ip_add = getIPAddress();
        $get_product_id = $_GET['add_to_cart'];
        $select_query = "select * from cart_details where IP_address = '$get_ip_add' and product_id = $get_product_id";
        $result_query = mysqli_query($conn, $select_query);
        $num_of_rows = mysqli_num_rows($result_query);
        if ($num_of_rows > 0) {
            echo "<script>alert('this item is already present in cart.')</script>";
            echo "<script>window.open('products.php','_self')</script>";
        } else {
            $insert_query = "insert into cart_details (product_id,IP_address,quantity) values ($get_product_id,'$get_ip_add',0)";
            $result_query = mysqli_query($conn, $insert_query);
            echo "<script>alert('Item is added to cart.')</script>";
            echo "<script>window.open('products.php','_self')</script>";
        }
    }
}

function cart_item_no() {
    if (isset($_GET['add_to_cart'])) {
        global $conn;
        $get_ip_add = getIPAddress();
        $select_query = "select * from cart_details where IP_address = '$get_ip_add'";
        $result_query = mysqli_query($conn, $select_query);
        $count_cart_items = mysqli_num_rows($result_query);
    } else {
        global $conn;
        $get_ip_add = getIPAddress();
        $select_query = "select * from cart_details where IP_address = '$get_ip_add'";
        $result_query = mysqli_query($conn, $select_query);
        $count_cart_items = mysqli_num_rows($result_query);
    }
    echo $count_cart_items;
}

function total_cart_price() {
    global $conn;
    $total = 0;
    $get_ip_add = getIPAddress();
    $cart_query = "select * from cart_details where ip_address = '$get_ip_add'";
    $result = mysqli_query($conn, $cart_query);
    while ($row = mysqli_fetch_array($result)) {
        $product_id = $row['product_id'];
        $select_products = "select * from products where product_id = $product_id";
        $result_products = mysqli_query($conn, $select_products);
        while ($row_product_price = mysqli_fetch_array($result_products)) {
            $product_price = array($row_product_price['price']);
            $product_values = array_sum($product_price);
            $total += $product_values;
        }
    }
    echo $total;
}

#get user details 

function get_user_order_details() {
    global $conn;
    $get_details = "select * from user_table where username = 'jp'";
    $result_query = mysqli_query($conn, $get_details);
    while ($row_query = mysqli_fetch_array($result_query)) {
        $user_id = $row_query['user_id'];
        if (isset($_GET['edit_account'])) {
            if (isset($_GET['mu_orders'])) {
                if (isset($_GET['delete_account'])) {
                    $get_orders = "select * from user_orders where user_id = $user_id and order_status = 'pending'";
                    $result_order_query = mysqli_query($conn, $get_orders);
                    $row_count = mysqli_num_rows($result_order_query);
                    if ($row_count > 0) {
                        echo "<h3 class='text-center'>You have <span class='text-danger'>$row_count</span>pending orders.</h3>";
                    }
                }
            }
        }
    }
}

?>