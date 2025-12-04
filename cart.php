<!-- connect file -->
<?php
 include('includes/connect.php');
 include('functions/common_function.php');
 session_start();
 ?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Smart Office-Cart details</title>
        <!-- bootstrap css link -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
        <!-- font awesome link -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
            integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- css file-->
        <link rel="stylesheet" href="./CSS/style.css">
        <style>
        .cart_img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }
        </style>
    </head>

    <body>
        <!-- navbar -->
      <div class="container-fluid p-0 ">
            <nav class="navbar navbar-expand-lg navbar-light bg-info">
                <div class="container-fluid">
                    <img src="./images/logo.jpg" alt="" class="logo">

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-semibold fs-5">

                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                            </li>

                            <!-- Office -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" id="officeDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Office
                                </a>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="officeDropdown">
                                    <li>
                                        <a class="dropdown-item" href="./All_products_page/search_paper.php">Paper</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="./All_products_page/search_ink.php">Ink &
                                            Toner</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="./All_products_page/search_stationery.php">Office
                                            Stationery</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="./All_products_page/search_accessories.php">Desk
                                            Accessories</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="./All_products_page/search_files.php">Files</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                            href="./All_products_page/search_writing_instrument.php">Writing
                                            Instrument</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                            href="./All_products_page/search_computer.php">Computer</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                            href="./All_products_page/search_attendance_machine.php">Biometric
                                            Attendance Machine</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="./All_products_page/search_dvr_nvr.php">DVR &
                                            NVR</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="./All_products_page/search_cctv.php">CCTV
                                            Camera</a>
                                    </li>
                                </ul>
                            </li>

                            <!-- School & College -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="schoolDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    School & College
                                </a>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="schoolDropdown">
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_accessories.php">Accessories</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_stationery.php">Stationery</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_art_accessories.php">Art Accessories</a>
                                    </li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_exam_pad.php">Exam
                                            Pad</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_writing_instrument.php">Writing
                                            Instrument</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_paper.php">Notebooks &
                                            Paper</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_teaching_aids.php">Teaching Aids</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_drawing_instrument.php">Drawing
                                            Instrument</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_ink.php">Ink &
                                            Toner</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_computer.php">Computer</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_attendance_machine.php">Biometric
                                            Attendance Machine</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_dvr_nvr.php">DVR &
                                            NVR</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_cctv.php">CCTV
                                            Camera</a></li>
                                </ul>
                            </li>

                            <!-- University -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="universityDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    University
                                </a>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="universityDropdown">
                                    <li><a class="dropdown-item" href="./All_products_page/search_cse_lab.php">CSE Lab
                                            Equipment</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_eee_lab.php">EEE Lab
                                            Equipment</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_civil_lab.php">Civil
                                            Lab Equipment</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_machanical_lab.php">Mechanical Lab
                                            Equipment</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_architecture_lab.php">Architecture Lab
                                            Equipment</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_accessories.php">Accessories</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_stationery.php">Stationery</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_art_accessories.php">Art Accessories</a>
                                    </li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_exam_pad.php">Exam
                                            Pad</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_writing_instrument.php">Writing
                                            Instrument</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_paper.php">Notebooks &
                                            Paper</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_teaching_aids.php">Teaching Aids</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_ink.php">Ink &
                                            Toner</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_attendance_machine.php">Biometric
                                            Attendance Machine</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_dvr_nvr.php">DVR &
                                            NVR</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_cctv.php">CCTV
                                            Camera</a></li>
                                </ul>
                            </li>

                            <!-- Factory -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="factoryDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    Factory
                                </a>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="factoryDropdown">
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_production.php">Production Equipment</a>
                                    </li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_material.php">Material
                                            Handling Equipment</a></li>
                                    <li>
                                        <search_packaging.phpa class="dropdown-item"
                                            href="./All_products_page/search_packaging.php">Packaging & Storage
                                            Equipment</a>
                                    </li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_quality.php">Quality &
                                            Testing Equipment</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_safety.php">Safety
                                            Equipment</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_utility.php">Utility
                                            Equipment</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_computer.php">Computer</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_dvr_nvr.php">DVR, NVR
                                            & CCTV Camera</a></li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_attendance_machine.php">Biometric
                                            Attendance Machine</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_paper.php">Paper</a>
                                    </li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_ink.php">Ink &
                                            Toner</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_stationery.php">Office
                                            Stationery</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_accessories.php">Desk
                                            Accessories</a></li>
                                    <li><a class="dropdown-item" href="./All_products_page/search_files.php">Files</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                            href="./All_products_page/search_writing_instrument.php">Writing
                                            Instrument</a></li>
                                </ul>
                            </li>

                            <!-- All Products -->
                            <li class="nav-item">
                                <a class="nav-link" href="./display_all.php">All Products</a>
                            </li>

                            <!-- Register -->
                            <?php
          if(!isset($_SESSION['username'])){
              echo "<li class='nav-item'>
                <a class='nav-link fw-bold text-white active' href='./users_area/user_registration.php'>Register</a>
              </li>";
          }
        ?>
                        </ul>

                        <!-- search bar -->
                        <form class="d-flex" action="search_product.php" method="get">
                            <input class="form-control me-2 w-50 m-auto" type="search" placeholder="Search"
                                aria-label="Search" name="search_data" />
                            <input type="submit" value="Search" class="btn btn-outline-light"
                                name="search_data_product">
                        </form>
                    </div>
                </div>
            </nav>
        </div>

        <!-- calling cart function -->
        <?php 
         cart();
         ?>
        <!-- Welcome page -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
            <ul class="navbar-nav me-auto">
                <?php
                if(!isset($_SESSION['username'])){
                    echo "<li class='nav-item'>
                    <a class='nav-link fw-bold' href='#'>Welcome Guest</a>
                </li>";
                } else{
                    echo "<li class='nav-item'>
                    <a class='nav-link fw-bold' href='./users_area/profile.php'>Welcome ".$_SESSION['username']."</a>
                </li>";
                }

                if(!isset($_SESSION['username'])){
                    echo "<li class='nav-item'>
                    <a class='nav-link fw-bold active' href='./users_area/user_login.php'>Login</a>
                </li>";
                } else{
                    echo "<li class='nav-item'>
                    <a class='nav-link fw-bold' href='./users_area/user_login.php'>Logout</a>
                </li>";
                
                }
                
                ?>
                <!-- Cart -->
                <li class="nav-item">
                    <a class="nav-link" href="cart.php">
                        <i class="fa-solid fa-cart-arrow-down text-warning"></i>
                        <sup class="text-light"><?php cart_item(); ?></sup>
                    </a>
                </li>
                
            </ul>
        </nav>

        <!-- Cart -->
        <div class="bg-light">
            <h3 class="text-center fw-bold">Cart Store</h3>
            <!-- <p class="text-center">Lorem ipsum dolor sit amet.</p> -->
        </div>

        <!-- cart table -->
        <div class="container">
            <div class="row">
                <form action="" method="post">
                    <table class="table table-bordered text-center">

                    <tbody>
                        
<!-- php code to display dynamic data -->

    <?php 
    $get_ip_add = getIPAddress();
    $total_price=0;
    $cart_query = "Select * from `cart_details` where ip_address='$get_ip_add'";
    $result = mysqli_query($con,$cart_query);
    $result_count=mysqli_num_rows($result);
    if($result_count>0){
        echo "<thead>
            <tr class='table-success'>
                <th>Product Title</th>
                <th>Product Image</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Remove</th>
                <th collapn='2'>Operations</th>
            </tr>
            </thead>";


    while($row=mysqli_fetch_array($result)){
        $product_id=$row['product_id'];
        $select_products="Select * from `products` where product_id='$product_id'";
        $result_products = mysqli_query($con,$select_products);
        while($row_product_price=mysqli_fetch_array($result_products)){
            $product_price=array($row_product_price['product_price']);
            $price_table=$row_product_price['product_price'];
            $product_title=$row_product_price['product_title'];
            $product_image1= $row_product_price['product_image1'];
            $product_values=array_sum($product_price);
            $total_price+=$product_values;

?>

    <tr>
        <td><?php echo $product_title ?></td>
        <td>
            <img src="./admin_area/product_images/<?php echo $product_image1 ?>" alt="" class="cart_img">
        </td>
        <td>
            <input type="text" value="1" name="qty" class="form-input w-50">
        </td>

        <!--- update button -->
        <?php 
            $get_ip_add = getIPAddress();
            if(isset($_POST['update_cart'])){
            $quantities=$_POST['qty'];
            $update_cart="update `cart_details` set quantity=$quantities where ip_address='$get_ip_add'";
            $result_products_quantity=mysqli_query($con,$update_cart);
            $total_price=$total_price*$quantities;
        }
        ?>

        <td><?php echo $price_table ?>/-</td>
        <td>
            <input type="checkbox" name="removeitem[]" value="<?php echo $product_id ?>">
        </td>
        <td>
            <!--  <button class="bg-info p-2 py-2 mx-1 border-0">Update</button>-->
            <input type="submit" value="Update Cart" class="bg-info p-2 py-2 mx-1 border-0" name="update_cart">
            <!--  <button class="bg-info p-2 py-2 mx-1 border-0">Remove</button> -->
            <input type="submit" value="Remove Cart" class="bg-info p-2 py-2 mx-1 border-0" name="remove_cart">
        </td>
    </tr>;
    
    <?php 
            }} }
            else{
                echo "<h2 class='text-center text-danger'>Cart is empty</h2>";
            }
        ?>
    </tbody>
    </table>
    <!-- subtotal -->
    <div class="d-flex mb-5">
        <?php 
            $get_ip_add = getIPAddress();
            $cart_query = "Select * from `cart_details` where ip_address='$get_ip_add'";
            $result = mysqli_query($con,$cart_query);
            $result_count=mysqli_num_rows($result);
            if($result_count>0){
                echo "<h4 class='px-3'>Subtotal:<strong class='text-info'> $total_price/-</strong></h4>
                <input type='submit' value='Continue Shopping' class='bg-info p-2 py-2 mx-1 border-0' name='continue_shopping'>
                <button class='bg-secondary p-3 py-2 border-0'><a href='./users_area/checkout.php' class='text-light text-decoration-none'>Proceed to Checkout</a></button>";
            } else{
                echo "<input type='submit' value='Continue Shopping' class='bg-info p-2 py-2 mx-1 border-0' name='continue_shopping'>";
            }

            if(isset($_POST['continue_shopping'])){
                echo "<script>window.open('index.php','_self')</script>";
            }
        ?>
    </div>
    </div>
    </div>
    </form>

    <!-- function to remove item -->
    <?php
         function remove_cart_itme(){
            global $con;
            if(isset($_POST['remove_cart'])){
                foreach($_POST['removeitem'] as $remove_id){
                    echo $remove_id;
                    $delete_query="Delete from `cart_details` where product_id=$remove_id";
                    $run_delete=mysqli_query($con,$delete_query);
                    if($run_delete){
                        echo "<script>window.open('cart.php','_self')</script>";
                    }
                }
            }
         }
         echo $remove_item=remove_cart_itme();
         ?>

    <!-- Include Footer -->
    <?php
        include("./includes/footer.php");
        ?>

    <!-- bootstrap js link -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
    </body>

</html>