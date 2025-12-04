<!-- connect file -->
<?php
 include('../includes/connect.php');
include('../functions/common_function.php');
 session_start();

 $admin_name = "Guest";
$admin_image = "default.png";

if(isset($_SESSION['admin_email'])){
    $admin_email = $_SESSION['admin_email'];
    $query = "SELECT * FROM admin_table WHERE admin_email='$admin_email'";
    $result = mysqli_query($con, $query);

    if($row = mysqli_fetch_assoc($result)){
        $admin_name = $row['admin_name'];
        $admin_image = $row['admin_image'];
    }
} else {
    header("Location: admin_login.php");
    exit();
}
 ?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Dashboard</title>
        <!-- bootstrap css link -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

        <!-- font awesome link -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
            integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- css file -->
        <link rel="stylesheet" href="../CSS/style.css">

        <style>
        .admin_image {
            width: 100px;
            object-fit: contain;
        }

        .footer {
            position: absolute;
            bottom: 0;
        }

        .product-img {
            width: 100px;
            object-fit: contain;
        }
        </style>
    </head>

    <body>
        <div class="container-fluid p-0">
            <!-- Admin welcome guest -->
            <nav class="navbar navbar-expand-lg navbar-lingt bg-info">
                <div class="container-fluid">
                    <a class="d-inline-flex text-decoration-none" href="">
                        <img src="../images/logo.jpg" alt="" class="d-block me-2" height="50" width="50">
                    <span class="fs-3 fw-bold text-warning">Smart Office</span>
                    </a>
                    <nav class="navbar navbar-expand-lg">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a href="#" class="nav-link text-white fw-bold">Welcome <span class="text-warning"><?php echo htmlspecialchars($admin_name); ?></span></a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </nav>
            <!-- Manage details-->
            <div class="bg-light">
                <h3 class="text-center p-2">Manage Details</h3>
            </div>
            <div class="row">
                <div class="col-md-12 bg-secondary p-2 d-flex align-items-center">
                    <div class="p-3">
                        <a href="#">
                            <img src="../images/<?php echo htmlspecialchars($admin_image); ?>" alt="Admin Image"
                                class="admin_image">
                        </a>
                        <p class="text-warning text-center fw-bold"><?php echo htmlspecialchars($admin_name); ?></p>
                    </div>
                    <div class="button text-center">
                        <button class="my-3 btn btn-light"><a href="insert_product.php"
                                class="nav-link text-dark p-1">Insert Products</a>
                            </button>
                        <button class="btn btn-light">
                            <a href="index.php?view_products" class="nav-link text-dark p-1">View
                                Products
                            </a>
                            </button>
                        <button class="btn btn-light">
                            <a href="index.php?insert_category" class="nav-link text-dark p-1">Insert
                                Categories
                            </a>
                            </button>
                        <button class="btn btn-light">
                            <a href="index.php?view_categories" class="nav-link text-dark p-1">View
                                Categories
                            </a>
                            </button>
                        <button class="btn btn-light">
                            <a href="index.php?insert_brand" class="nav-link text-dark p-1">Insert
                                Brands
                            </a>
                            </button>
                        <button class="btn btn-light">
                            <a href="" class="nav-link text-dark p-1">View Brands</a>
                        </button>
                        <button class="btn btn-light">
                            <a href="index.php?list_orders" class="nav-link text-dark p-1">All Orders</a>
                        </button>
                        <button class="btn btn-light">
                            <a href="index.php?list_payments" class="nav-link text-dark p-1">All
                                Payments
                            </a>
                        </button>
                        <button class="btn btn-light">
                            <a href="index.php?list_users" class="nav-link text-dark p-1">List Users
                            </a>
                        </button>

                        <button class="btn btn-warning">
                            <a href="admin_logout.php" class="nav-link text-dark p-1 fw-bold">Logout</a>
                    </button>
                    </div>
                </div>
            </div>

            <!-- insert categories -->
            <div class="container mt-3 mb-5">
                <?php
                if(isset($_GET['insert_category'])){
                    include('insert_categories.php');
                }
                 if(isset($_GET['insert_brand'])){
                    include('insert_brands.php');
                }
                 if(isset($_GET['view_products'])){
                    include('view_products.php'); 
                }
                 if(isset($_GET['edit_products'])){
                    include('edit_products.php'); 
                }
                if(isset($_GET['delete_product'])){
                    include('delete_product.php'); 
                }
                if(isset($_GET['view_categories'])){
                    include('view_categories.php'); 
                }
                if(isset($_GET['edit_category'])){
                    include('edit_category.php'); 
                }
                if(isset($_GET['delete_category'])){
                    include('delete_category.php'); 
                }
                if(isset($_GET['list_orders'])){
                    include('list_orders.php'); 
                }
                if(isset($_GET['delete_list_order'])){
                    include('delete_list_order.php'); 
                }
                if(isset($_GET['list_payments'])){
                    include('list_payments.php'); 
                }
                if(isset($_GET['delete_list_payments'])){
                    include('delete_list_payments.php'); 
                }
                if(isset($_GET['list_users'])){
                    include('list_users.php'); 
                }
                if(isset($_GET['delete_list_users'])){
                    include('delete_list_users.php'); 
                }

                ?>
            </div>


            <!-- Include Footer -->
           
        </div>


        <!-- bootstrap js link -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
        </script>

        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"
            integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous">
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js"
            integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous">
        </script>
    </body>

</html>