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
        <title>User Registration</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- css file-->
        <link rel="stylesheet" href="./CSS/style.css">

        <style>
       
        </style>

    </head>

    <body class="bg-secondary text-light">
        <div class="container my-3">
            <h2 class="text-center text-warning">New User Registration</h2>
            <div class="row d-flex justify-content-center">
                <div class="col-lg-12 col-xl-6">
                    <form action="" method="post" enctype="multipart/form-data">
                        <!-- Username -->
                        <div class="form-outline mb-2">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="user_username"
                                placeholder="Enter your username" required>
                        </div>
                        <!-- Email -->
                        <div class="form-outline mb-2">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="user_email" placeholder="Enter your email"
                                required>
                        </div>
                        <!-- Image -->
                        <div class="form-outline mb-2">
                            <label class="form-label">User Image</label>
                            <input type="file" class="form-control" name="user_image" required>
                        </div>
                        <!-- Password -->
                        <div class="form-outline mb-2">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="user_password"
                                placeholder="Enter your password" required>
                        </div>
                        <!-- Confirm Password -->
                        <div class="form-outline mb-2">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" name="conf_user_password"
                                placeholder="Confirm password" required>
                        </div>
                        <!-- Address -->
                        <div class="form-outline mb-2">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="user_address" placeholder="Enter your address"
                                required>
                        </div>
                        <!-- Contact -->
                        <div class="form-outline mb-2">
                            <label class="form-label">Contact</label>
                            <input type="text" class="form-control" name="user_contact"
                                placeholder="Enter your mobile number" required>
                        </div>
                        <div class="mt-2 pt-2">
                            <input type="submit" value="Sing up" class="btn btn-warning fw-bold" name="user_register">
                            <p class="small mt-2 fw-bold">Already have an account? <a href="user_login.php"
                                    class="text-warning">Login</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>

</html>

<!--PHP Code-->

<?php
if(isset($_POST['user_register'])){
    $username = $_POST['user_username'];
    $email = $_POST['user_email'];
    $password = $_POST['user_password'];
    $conf_password = $_POST['conf_user_password'];
   $address = mysqli_real_escape_string($con, $_POST['user_address']);
    $contact = $_POST['user_contact'];
    $image = $_FILES['user_image']['name'];
    $tmp_image = $_FILES['user_image']['tmp_name'];
    $user_ip = getIPAddress();

    // Check username or email already exists
    $check_query = "SELECT * FROM `user_table` WHERE username='$username' OR user_email='$email'";
    $check_result = mysqli_query($con, $check_query);
    if(mysqli_num_rows($check_result) > 0){
        echo "<script>alert('Username or email already exists!')</script>";
    } elseif($password !== $conf_password){
        echo "<script>alert('Passwords do not match!')</script>";
    } else {
        // Hash password
        $hash_password = password_hash($password, PASSWORD_DEFAULT);
        // Move image
        move_uploaded_file($tmp_image, "./user_images/$image");

        // Insert user
        $insert_query = "INSERT INTO `user_table` 
        (username, user_email, user_password, user_image, user_ip, user_address, user_mobile) 
        VALUES ('$username','$email','$hash_password','$image','$user_ip','$address','$contact')";
        $insert_result = mysqli_query($con, $insert_query);

        if($insert_result){
            $_SESSION['username'] = $username;
//  $user_id =  $_SESSION['id'];
                echo "<script>window.open('user_login.php','_self')</script>";

            // Check cart items
            $cart_query = "SELECT * FROM `cart_details` WHERE user_id='$user_id'";
            $cart_result = mysqli_query($con, $cart_query);
            if(mysqli_num_rows($cart_result) > 0){
                echo "<script>alert('You have items in your cart!')</script>";
                echo "<script>window.open('checkout.php','_self')</script>";
            } else {
                echo "<script>window.open('../index.php','_self')</script>";
            }
        } else {
            echo "<script>alert('Registration failed! Try again.')</script>";
        }
    }
}
?>