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
        <title>Smart Office..</title>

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
        body {
            overflow-x: hidden;
        }

        .logo {
            width: 5%;
            height: 5%;
        }

        .carousel-item img {
            height: 400px;
            margin-bottom: 5px;
        }

        .multiple-text {
            display: inline-block;
            position: relative;
            left: -20px;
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
        <div>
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

                // Login & Logout
                if(!isset($_SESSION['username'])){
                    echo "<li class='nav-item'>
                    <a class='nav-link fw-bold active' href='./users_area/user_login.php'>Login</a>
                </li>";
                } else{
                    echo "<li class='nav-item'>
                    <a class='nav-link fw-bold' href='./users_area/logout.php'>Logout</a>
                </li>";
                }

                // My Account
                if(isset($_SESSION['username'])){
                    echo "<li class='nav-item'>
                    <a class='nav-link fw-bold' href='./users_area/profile.php'>My Account</a>
                    </li>";
                    }else{

                    }
                ?>

                    <!-- Cart -->
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="fa-solid fa-cart-arrow-down text-warning"></i>
                            <sup class="text-light"><?php cart_item(); ?></sup>
                        </a>
                    </li>

                    <!-- Total price -->
                    <?php 
                    if(isset($_SESSION['username'])){
                        echo '<li class="nav-item fw-bold">
                        <a class="nav-link" aria-disabled="true">
                        Total Price: '.total_cart_price().' /-
                        </a>
                        </li>';
                    }
                ?>
                </ul>
                
                <h5 class="text-warning pe-2"><span class="multiple-text text-white fs-6"></span>Free Shipping</h5>

            </nav>
        </div>

        <!-- Carousel -->
        <div class="container-fluid p-0">
            <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item">
                        <img src="./images/image1.png" class=" w-100" alt="...">
                    </div>
                    <div class="carousel-item active">
                        <img src="./images/image2.png" class="w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="./images/image3.png" class="w-100" alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>

        <!-- advantage-banner -->
        <div class="my-2 ">
            <img class="w-100 m-auto" src="./images/advantage-banner-new.png" alt="">
        </div>

        <!-- Cart -->
        <div class=" bg-secondary bg-gradientpy-1 text-center text-light py-1 mt-3">
            <h3 class="fw-bold m-0">Products Store</h3>
            <p class="">Lorem ipsum dolor sit amet.</p>
        </div>

        <div class="row px-1">
            <div class="col-md-10">
                <!-- All Products -->
                <div class="row">

                    <?php 
                    // calling function
                    getproducts();
                    get_unique_categories();
                    //$ip = getIPAdderess();
                    //echo 'User Real IP Address - '.$ip;
                ?>
                </div>
            </div>
            <div class="col-md-2 bg-secondary p-0">
                <!-- sidenav -->
                <ul class="navbar-nav me-auto text-center">
                    <li class="nav-item bg-info">
                        <a href="#" class="nav-link text-light fw-bold">
                            <h2>Categories</h2>
                        </a>
                    </li>

                    <?php 
                    // calling functon
                    getcategories();
                    ?>
                </ul>
            </div>
        </div>

        <!-- Include Footer -->
        <?php
        include("./includes/footer.php");
        ?>

        <!-- Typed js -->
        <script src="https://unpkg.com/typed.js@2.0.16/dist/typed.umd.js"></script>

        <!--Custom js-->
        <script src="CSS/script.js"></script>

        <!-- bootstrap js link -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
        </script>
    </body>

</html>