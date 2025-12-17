<?php
//including connect file
//include('./includes/connect.php');

// session_start();
// getting products
function getproducts(){
    global $con;

    // condition to check isset or not
    if(!isset($_GET['category'])){ 

    $select_query="Select *from `products` order by rand() LIMIT 0,9"; 
    $result_query=mysqli_query($con,$select_query);
    // $row=mysqli_fetch_assoc($result_query);
    // echo $row['product_title'];
    while($row=mysqli_fetch_assoc($result_query)){
        $product_id=$row['product_id'];
        $product_title=$row['product_title'];
        $product_description=$row['product_description'];
        $product_keywords=$row['product_keywords'];
        $product_image1=$row['product_image1'];
        $product_price=$row['product_price'];

        $category_id=$row['category_id'];

        echo "<div class='col-md-4 mb-2'>
        <div class='card'>
            <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text'>Price: $product_price /-</p>
                    <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to cart</a>
                    <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
                </div>
            </div>
        </div>";
    }
    }
}


// getting all products
function get_all_product(){
    global $con;

    // condition to check isset or not
    if(!isset($_GET['category'])){

    $select_query="Select *from `products` order by rand()"; 
    $result_query=mysqli_query($con,$select_query);
    // $row=mysqli_fetch_assoc($result_query);
    // echo $row['product_title'];
    while($row=mysqli_fetch_assoc($result_query)){
        
        $product_id=$row['product_id'];
        $product_title=$row['product_title'];
        $product_description=$row['product_description'];
        $product_keywords=$row['product_keywords'];
        $product_image1=$row['product_image1'];
        $product_price=$row['product_price'];
        $category_id=$row['category_id'];
        
        echo "<div class='col-md-4 mb-2'>
        <div class='card'>
            <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text'>Price: $product_price/-</p>
                    
                    <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to cart</a>
                    <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
                </div>
            </div>
        </div>";
    }
}
}

// getting unique categories
function get_unique_categories(){
    global $con;

    // condition to check isset or nots
    if(isset($_GET['category'])){
        $category_id=$_GET['category'];

    $select_query="Select *from `products` where category_id=$category_id";
    $result_query=mysqli_query($con,$select_query);
    $num_of_rows=mysqli_num_rows($result_query);
    if($num_of_rows==0){
        echo "<h2 class='text-center text-danger m-0'>No Stock for this category!</h2>";
    }

    while($row=mysqli_fetch_assoc($result_query)){
        $product_id=$row['product_id'];
        $product_title=$row['product_title'];
        $product_description=$row['product_description'];
        $product_keywords=$row['product_keywords'];
        $product_image1=$row['product_image1'];
        $product_price=$row['product_price'];
        $category_id=$row['category_id'];
        echo "<div class='col-md-4 mb-2'>
        <div class='card'>
            <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text'>Price: $product_price/-</p>
                    <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to cart</a>
                    <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
                </div>
            </div>
        </div>";
    }
}
}  

// displaying categories in sidenav
function getcategories(){
    global $con;
    $select_categories="Select *from `categories`";
    $result_categories=mysqli_query($con,$select_categories);
    while($row_data=mysqli_fetch_assoc($result_categories)){
        $category_title=$row_data['category_title'];
        $category_id=$row_data['category_id'];
        echo " <li class='nav-item'>
        <a href='index.php?category=$category_id' class='nav-link text-light fs-3 p-0'>$category_title</a></li>";
    }
}

// searching product function
function search_product(){
    global $con;

    if(isset($_GET['search_data_product'])){
    $search_data_value=$_GET['search_data'];
    $seach_query="Select * from `products` where product_keywords like '%$search_data_value%'";
    $result_query=mysqli_query($con,$seach_query);
    
    $num_of_rows=mysqli_num_rows($result_query);
    if($num_of_rows==0){
        echo "<h2 class='text-center text-danger m-0'>This product is no Stock for this category!</h2>";
    }
    while($row=mysqli_fetch_assoc($result_query)){
        $product_id=$row['product_id'];
        $product_title=$row['product_title'];
        $product_description=$row['product_description'];
        $product_keywords=$row['product_keywords'];
        $product_image1=$row['product_image1'];
        $product_price=$row['product_price'];
        $category_id=$row['category_id'];
        echo "<div class='col-md-4 mb-2'>
        <div class='card'>
            <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text'>Price: $product_price/-</p>
                    <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to cart</a>
                    <a href='product_details.php?product_id=$product_id' class='btn btn-secondary'>View more</a>
                </div>
            </div>
        </div>";
    }
    }
}


// view details function
function view_details(){
    global $con;

// condition to check isset or not
if(isset($_GET['product_id'])){
    if(!isset($_GET['category'])){
    $product_id=$_GET['product_id'];
    $select_query="Select *from `products` where product_id=$product_id"; 
    $result_query=mysqli_query($con,$select_query);
    
    while($row=mysqli_fetch_assoc($result_query)){
        $product_id=$row['product_id'];
        $product_title=$row['product_title'];
        $product_description=$row['product_description'];
        $product_keywords=$row['product_keywords'];
        $product_image1=$row['product_image1'];
        $product_image2=$row['product_image2'];
        $product_image3=$row['product_image3'];
        $product_price=$row['product_price'];
        $category_id=$row['category_id'];
        echo "<div class='col-md-4 mb-2'>
        <div class='card'>
            <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text'>Price: $product_price/-</p>
                   
                    <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to cart</a>
                    <a href='index.php' class='btn btn-secondary'>Go Home</a>
                </div>
            </div>
        </div>
        <div class='col-md-8'>
            <div class='row'>
                <div class='col-md-12'>
                    <h4 class='text-center text-info mb-5'>Related products</h4>
                    </div>
                        <div class='col-md-6'>
                            <img src='./admin_area/product_images/$product_image2' class='card-img-top' alt='$product_title'>
                            </div>
                            <div class='col-md-6'>
                                <img src='./admin_area/product_images/$product_image3' class='card-img-top' alt='$product_title'>
                            </div>
                        </div>
                    </div>";
                }
            }
    }
}


// condition to check isset or not
if(isset($_GET['product_title'])){
    if(!isset($_GET['category'])){
    $product_title=$_GET['product_title'];
    $select_query="Select *from `products` where product_title=$product_title"; 
    $result_query=mysqli_query($con,$select_query);
    
    while($row=mysqli_fetch_assoc($result_query)){
        $product_title=$row['product_title'];
        $product_description=$row['product_description'];
        $product_keywords=$row['product_keywords'];
        $product_image1=$row['product_image1'];
        $product_image2=$row['product_image2'];
        $product_image3=$row['product_image3'];
        $product_price=$row['product_price'];
        $category_id=$row['category_id'];
        echo "<div class='col-md-4 mb-2'>
        <div class='card'>
            <img src='./admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text'>Price: $product_price/-</p>
                   
                    <a href='index.php?add_to_cart=$product_id' class='btn btn-info'>Add to cart</a>
                    <a href='index.php' class='btn btn-secondary'>Go Home</a>
                </div>
            </div>
        </div>
        <div class='col-md-8'>
            <div class='row'>
                <div class='col-md-12'>
                    <h4 class='text-center text-info mb-5'>Related products</h4>
                    </div>
                        <div class='col-md-6'>
                            <img src='./admin_area/product_images/$product_image2' class='card-img-top' alt='$product_title'>
                            </div>
                            <div class='col-md-6'>
                                <img src='./admin_area/product_images/$product_image3' class='card-img-top' alt='$product_title'>
                            </div>
                        </div>
                    </div>";
        }
     }
}

// get ip address function
function getIPAddress(){
    // whether ip is from the share internet
    if(!empty($_SERVER['HTTP_CLIENT_IP'])){
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    // whether ip is from the proxy
    elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    // whether ip is from the remote address
    else{
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}
// $ip = getIPAdderess();
// echo 'User Real IP Address - '.$ip;

// cart function
function cart(){
    if(isset($_GET['add_to_cart'])){
        global $con;
        $get_ip_add = getIPAddress();
        $get_product_id=$_GET['add_to_cart'];
         $user_id=$_SESSION['id'];
        // echo "<pre>";
        // print_r($_SESSION);
        // exit();
        $select_query="Select * from `cart_details` where user_id='$user_id' and product_id=$get_product_id";
        $result_query=mysqli_query($con,$select_query);
        $num_of_rows=mysqli_num_rows($result_query);
        if($num_of_rows>0){
            echo "<script>alert('This is already present  inside cart')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        }else{
         $user_id = $_SESSION['id'];

            $insert_query="insert into `cart_details` (product_id,user_id, ip_address, quantity) values ($get_product_id,$user_id,'$get_ip_add',0)";
            $result_query=mysqli_query($con,$insert_query);
            echo "<script>alert('Item is added to cart')</script>";
            echo "<script>window.open('index.php','_self')</script>";
        }
    }
}

// function to get cart item numbers
function cart_item(){
    if(isset($_GET['add_to_cart'])){
        global $con;
        $get_ip_add = getIPAddress();
         $user_id = $_SESSION['id'];
        $select_query="Select * from `cart_details` where user_id='$user_id'";
        $result_query=mysqli_query($con,$select_query);
        $count_cart_items=mysqli_num_rows($result_query);
        }
            if(isset($_SESSION['id']))
            {
        global $con;
        $get_ip_add = getIPAddress();
        //$count_cart_items = 0;
          $user_id = $_SESSION['id'];
        
        $select_query="Select * from `cart_details` where user_id='$user_id'";
        $result_query=mysqli_query($con,$select_query);
        $count_cart_items=mysqli_num_rows($result_query);
            }
        
        
        else{
            $count_cart_items = 0;
        }
        echo $count_cart_items;
}

// total product price functon
function total_cart_price(){
    global $con;
    $get_ip_add = getIPAddress();
    $total_price=0;
         $user_id = $_SESSION['id'];

    $cart_query = "Select * from `cart_details` where user_id='$user_id'";
    $result = mysqli_query($con,$cart_query);
    while($row=mysqli_fetch_array($result)){
        $product_id=$row['product_id'];
        $select_products="Select * from `products` where product_id='$product_id'";
        $result_products = mysqli_query($con,$select_products);
        while($row_product_price=mysqli_fetch_array($result_products)){
            $product_price=array($row_product_price['product_price']);
            $product_values=array_sum($product_price);
            $total_price+=$product_values;
        }
    }
    return $total_price;
}

// get user order details
function get_user_order_details(){
    global $con;
    $username=$_SESSION['username'];
         $user_id = $_SESSION['id'];
    
    $get_details="Select * from `user_table` where user_id='$user_id'";
    $result_query=mysqli_query($con, $get_details);
    while($row_query=mysqli_fetch_array($result_query)){
        $user_id=$row_query['user_id'];
   
        if(!isset($_GET['edit_account'])){
            if(!isset($_GET['my_orders'])){
               if(!isset($_GET['delete_account'])){
                $get_orders="Select * from `user_orders` where user_id=$user_id and order_status='pending'";
                $result_orders_query=mysqli_query($con, $get_orders);
                $row_count=mysqli_num_rows($result_orders_query);
                if($row_count>0){
                    echo "<h3 class='text-center mt-5 mb-3 text-success'>You have <span class='text-danger'>$row_count </span>pending orders</h3>
                    <P class='text-center'><a href='profile.php?my_orders' class='text-dark'>Order Details</a></P>
                    ";
                }else{
                    echo "<h3 class='text-center mt-5 mb-3 text-success'>You have zero pending orders</h3>
                    <P class='text-center'><a href='../index.php'class='text-dark'>Explore products</a></P>
                    ";
                }
               } 
            }
        }
    }
}


// Paper Products
function getPaperProducts() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%paper%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Paper Products Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_paper.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Ink Products
function getInkProducts() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%ink%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Paper Products Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_ink.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Stationery Products
function getStationery() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%stationery%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Paper Products Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_stationery.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Desk Stationery Products
function getDeskAccessories() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Accessories%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Paper Products Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_accessories.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// File Products
function getFiles() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Files%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Paper Products Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_files.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Writing Instrument Products
function getWritingInstrument() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Writing Instrument%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Paper Products Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_writing_instrument.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}


// Computer Products
function getComputer() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Computer%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Paper Products Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_computer.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Attendance Machine Products
function getAttendanceMachine() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Attendance Machine%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Paper Products Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='attendance_machine=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// DVR & NVR Products
function getDvrNvr() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%DVR & NVR%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No DVR & NVRPaper Products Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_dvr_nvr.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// CCTV Camera Products
function getCctvCamera() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%CCTV Camera%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No CCTV Camera Products Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_cctv.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Art accessories
function getArtAccessories() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Art Accessories%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Art Accessories Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_art_accessories.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Exam Pad
function getExamPad() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Exam Pad%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Exam pad Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_exam_pad.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Teaching Aids
function getTeachingAids() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Teaching Aids%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Teaching Aids Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_teaching_aids.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Drawing Instrument
function getDrawingInstrument() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Drawing%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Drawing Instrument Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_drawing_instrument.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// CSE Lab
function getCseLab() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%CSE%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No CSE Lab Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_cse_lab.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// EEE Lab
function getEeeLab() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%EEE%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No EEE Lab Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_eee.lab.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Civil Lab
function getCivilLab() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Civil%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Civil Lab Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_civil.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Machanical Lab
function getMachanicalLab() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Civil%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Machanical Lab Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_machanical_lab.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Architecture Lab
function getArchitectureLab() {
    global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Civil%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Architecture Lab Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_architecture_lab.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Production Equipment
function getProduction() {
 global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Production%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Production Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_production.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Material Equipment
function getMaterial() {
 global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Material%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Material Handling Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_material.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}


// Packaging Equipment
function getPackaging() {
 global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Packaging%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Packaging & Storage Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_packaging.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}


// Quality Testing
function getQualityTesting() {
 global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Qulity Testing%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Quality & Testing Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_quality.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}


// safety
function getSafety() {
 global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Safety%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Safety Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_safety.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// utility
function getUtility() {
 global $con;

    $select_query = "SELECT * FROM `products` WHERE product_title LIKE '%Utility%' OR category_id = 1"; 

    $result_query = mysqli_query($con, $select_query);

    if(mysqli_num_rows($result_query) == 0){
        echo "<h3 class='text-center text-danger'>No Utility Equipment Available</h3>";
    }

    while($row = mysqli_fetch_assoc($result_query)){
        $product_id = $row['product_id'];
        $product_title = $row['product_title'];
        $product_description = $row['product_description'];
        $product_image1=$row['product_image1'];
        $product_price = $row['product_price'];

        echo "
        <div class='col-md-4 mb-2'>
            <div class='card'>
                <img src='../admin_area/product_images/$product_image1' class='card-img-top' alt='$product_title'>
                <div class='card-body'>
                    <h5 class='card-title'>$product_title</h5>
                    <p class='card-text'>$product_description</p>
                    <p class='card-text fw-bold'>Price: $product_price /-</p>
                    <a href='search_utility.php?add_to_cart=$product_id' class='btn btn-info'>Add to Cart</a>
                </div>
            </div>
        </div>";
    }
}

// Add to cart
function addToCart() {
    global $con;
    if (isset($_GET['add_to_cart'])) {
        $product_id = $_GET['add_to_cart'];
        $ip = getIPAddress();
        if(isset($_SESSION['id']))
        {
 $user_id=$_SESSION['id'];

        // condition to check isset or not
        $check_query = "SELECT * FROM `cart_details` WHERE user_id='$user_id' AND product_id=$product_id";
        $result = mysqli_query($con, $check_query);

        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('This product is already added to cart!');</script>";
            echo "<script>window.open('search_paper.php','_self');</script>";
        } else {
            $insert_query = "INSERT INTO `cart_details` (product_id,user_id, ip_address, quantity) VALUES ($product_id,$user_id, '$ip', 1)";
            mysqli_query($con, $insert_query);
            echo "<script>alert('Product added to cart successfully!');</script>";
            echo "<script>window.open('search_paper.php','_self');</script>";
        }
        }
        else{
            echo "<script>window.open('../users_area/user_login.php','_self');</script>";

        }
        
    }
}

?>


