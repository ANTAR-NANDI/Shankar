<?php 
include('../includes/connect.php'); 
include('../functions/common_function.php');
@session_start();
?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Smart Office-Payment details</title>

        <!-- bootstrap css link -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

        <style>
        .payment_img {
            width: 40%;
            margin: auto;
            display: block;
        }

        .logo {
            width: 7%;
            height: 7%;
        }
        </style>

    </head>

    <body>

        <!-- php code to access user id -->
        <?php
// $user_ip=getIPAddress();
// echo "<pre>";
// print_r($_SESSION);
// exit();
$user_id=$_SESSION['id'];


$get_user="Select * from `user_table` where user_id='$user_id'";
$result=mysqli_query($con,$get_user);
$run_query=mysqli_fetch_array($result);
// $user_id=$run_query['user_id'];

?>
              
                   
        <div class="containrcontainer-fluid p-0">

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
                    <a class='nav-link fw-bold' href='#'>Welcome ".$_SESSION['username']."</a>
                </li>";
                }
                if(!isset($_SESSION['username'])){
                    echo "<li class='nav-item'>
                    <a class='nav-link fw-bold' href='./user_login.php'>Login</a>
                </li>";
                } else{
                    echo "<li class='nav-item'>
                    <a class='nav-link fw-bold' href='logout.php'>Logout</a>
                </li>";
                }
                ?>
                </ul>
            </nav>

            <!-- payment option -->

            <div>
                <h2 class="text-center text-info my-3">Payment Options</h2>

                <div class="row text-center my-5">
                    <!-- Pay Online Section -->
                    <div class="col-md-6">
                        <a href="order.php?user_id=<?php echo $user_id ?>" class="text-decoration-none text-dark">
                            <h2>Pay Online</h2>
                        </a>

                        <!-- Online Payment Logos -->
                        <div class="row justify-content-center align-items-center mt-3 g-0">
                            <div class="col-3 col-md-2 px-1">
                                <a href="https://merchant-cpp.labs.bka.sh/sign-in" target="_blank"
                                    class="text-decoration-none text-dark d-block">
                                    <img src="../images/bkash.png" class="img-fluid rounded shadow-sm"
                                        style="width:65px;" alt="bKash">
                                    <p class="small mt-1 fw-semibold mb-0">bKash</p>
                                </a>
                            </div>
                            <div class="col-3 col-md-2 px-1">
                                <a href="https://www.nagad.com.bd" target="_blank"
                                    class="text-decoration-none text-dark d-block">
                                    <img src="../images/nagad.png" class="img-fluid rounded shadow-sm"
                                        style="width:65px;" alt="Nagad">
                                    <p class="small mt-1 fw-semibold mb-0">Nagad</p>
                                </a>
                            </div>
                            <div class="col-3 col-md-2 px-1">
                                <a href="https://www.dutchbanglabank.com/rocket/" target="_blank"
                                    class="text-decoration-none text-dark d-block">
                                    <img src="../images/rocket.png" class="img-fluid rounded shadow-sm"
                                        style="width:65px;" alt="Rocket">
                                    <p class="small mt-1 fw-semibold mb-0">Rocket</p>
                                </a>
                            </div>
                            <div class="col-3 col-md-2 px-1">
                                <a href="https://www.upaybd.com" target="_blank"
                                    class="text-decoration-none text-dark d-block">
                                    <img src="../images/upay.png" class="img-fluid rounded shadow-sm"
                                        style="width:65px;" alt="Upay">
                                    <p class="small mt-1 fw-semibold mb-0">Upay</p>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Pay Offline Section -->
                    <div class="col-md-6 mt-4 mt-md-0">
                        <h6>If you offline payment, click here</h6>
                        <a href="order.php?user_id=<?php echo $user_id ?>" class="text-dark">
                            <h2>Pay Offline</h2>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Bank Details Section -->
            <div class="col-md-12 mt-4">
                <h2 class="text-dark text-center mb-3">Bank Account Details</h2>
                <p></p>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center">
                        <thead class="table-info">
                            <tr>
                                <th>DBBL</th>
                                <th>Sonali</th>
                                <th>Pubali</th>
                                <th>DBBL</th>
                                <th>Sonali</th>
                                <th>Pubali</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="fs-6">
                                <td>
                                    <strong>Bank Name:</strong> DBBL<br>
                                    <strong>Account No:</strong> 03333333<br>
                                    <strong>Routing No:</strong> 0342<br>
                                    <strong>Branch Name:</strong> Demo Branch
                                </td>
                                <td>
                                    <strong>Bank Name:</strong> DBBL<br>
                                    <strong>Account No:</strong> 03333333<br>
                                    <strong>Routing No:</strong> 0342<br>
                                    <strong>Branch Name:</strong> Demo Branch
                                </td>
                                <td>
                                    <strong>Bank Name:</strong> DBBL<br>
                                    <strong>Account No:</strong> 03333333<br>
                                    <strong>Routing No:</strong> 0342<br>
                                    <strong>Branch Name:</strong> Demo Branch
                                </td>
                                <td>
                                    <strong>Bank Name:</strong> DBBL<br>
                                    <strong>Account No:</strong> 03333333<br>
                                    <strong>Routing No:</strong> 0342<br>
                                    <strong>Branch Name:</strong> Demo Branch
                                </td>
                                <td>
                                    <strong>Bank Name:</strong> DBBL<br>
                                    <strong>Account No:</strong> 03333333<br>
                                    <strong>Routing No:</strong> 0342<br>
                                    <strong>Branch Name:</strong> Demo Branch
                                </td>
                                <td>
                                    <strong>Bank Name:</strong> DBBL<br>
                                    <strong>Account No:</strong> 03333333<br>
                                    <strong>Routing No:</strong> 0342<br>
                                    <strong>Branch Name:</strong> Demo Branch
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="text-center my-3">
                        <a href="https://web.whatsapp.com/l"
                            target="_blank" class="btn btn-success">
                            Send Payment Screenshot via WhatsApp
                        </a>
                    </div>

                </div>
            </div>


        </div>

    </body>

</html>