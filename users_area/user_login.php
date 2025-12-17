<?php 
include('../includes/connect.php'); 
include('../functions/common_function.php');
 session_start();
?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>User Login</title>

        <!-- bootstrap css link -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

        <style>
        body {
            overflow: hidden;
        }
        </style>

    </head>

    <body class="">
        <div class="container-fluid my-5">
            <h2 class="text-center">User Login</h2>
            <p class="text-center text-warning m-0">Already have an account login now !</p>
            <div class="row d-flex justify-content-center">
                <div class="col-lg-6 col-xl-4">
                    <img src="../users_area/user_images/login.jpg" alt="User Registration" class="img-fluid">
                </div>
                <div class="col-lg-6 col-xl-5 my-5">
                    <form action="" method="post">
                        <div class="form-outline mb-4">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="user_email"
                                placeholder="Enter your Email" required>
                        </div>
                        <div class="form-outline mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="user_password"
                                placeholder="Enter your password" required>
                        </div>
                        <div class="mt-4 pt-2">
                            <input type="submit" value="Sign in" class="btn btn-info fw-bold" name="user_login">
                            <p class="small mt-2 fw-bold">Don't have an account? <a href="user_registration.php"
                                    class="text-danger">Register</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
 </body>

</html>


        <!-- PHP Code -->

<?php

if (isset($_POST['user_login'])) {
    $user_email = $_POST['user_email'];
    $password = $_POST['user_password'];

    $query = "SELECT * FROM `user_table` WHERE user_email='$user_email'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verify password (use password_verify if you store hashed passwords)
        if (password_verify($password, $row['user_password']) || $password === $row['user_password']) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['id'] = $row['user_id'];
            
            $user_ip = getIPAddress();
$user_id = $_SESSION['id'];
            // Check cart items
            $cart_query = "SELECT * FROM `cart_details` WHERE user_id='$user_id'";
            $cart_result = mysqli_query($con, $cart_query);

            echo "<script>alert('Successful login')</script>";
                echo "<script>window.open('profile.php','_self')</script>";
            
            // if (mysqli_num_rows($cart_result) > 0) {
            //     echo "<script>window.open('payment.php','_self')</script>";
            // } else {
            //     echo "<script>window.open('profile.php','_self')</script>";
            // }
        } else {
            echo "<script>alert('Invalid password')</script>";
        }
    } else {
        echo "<script>alert('Username not found')</script>";
    }
}


?>
   