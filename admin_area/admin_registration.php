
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
        <title>Admin Registration</title>

        <!-- bootstrap css link -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">

        <!-- font awesome link -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
            integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- css file -->

        <style>
        body {
            overflow: hidden;
        }
        </style>

    </head>

    <body class="bg-secondary text-light">
        <div class="container-fluid m-3">
            <h2 class="text-center">Admin Registration</h2>
            <p class="text-center text-warning mb-4">Don't have an account create now !</p>
            <div class="row d-flex justify-content-center">
                <div class="col-lg-6 col-xl-4 mt-2">
                    <img src="../images/adminreg.jpg" alt="Admin Registration" class="img-fluid">
                </div>
                <div class="col-lg-6 col-xl-5">
                    <form action="" method="post" enctype="multipart/form-data">
                        <div class="form-outline">
                            <label for="adminname" class="form-lable mb-1">Adminname</label>
                            <input type="text" id="admin_name" name="admin_name" placeholder="Enter your adminname"
                                require="required" class="form-control mb-2">
                        </div>
                        <div class="form-outline">
                            <label for="email" class="form-lable mb-1">Email</label>
                            <input type="text" id="email" name="admin_email" placeholder="Enter your email" require="required"
                                class="form-control mb-2">
                        </div>
                        <div class="form-outline mb-2">
                            <label class="form-label">Admin Image</label>
                            <input type="file" class="form-control" name="admin_image" required>
                        </div>
                        <div class="form-outline">
                            <label for="password" class="form-lable mb-1">Password</label>
                            <input type="text" id="password" name="admin_password" placeholder="Enter your password"
                                require="required" class="form-control mb-2">
                        </div>
                        <div class="form-outline">
                            <label for="confrim_password" class="form-lable mb-1">Confrim Password</label>
                            <input type="text" id="confrim_password" name="conf_admin_password"
                                placeholder="Enter your confrim_password" require="required" class="form-control mb-3">
                        </div>
                        <div>
                            <input type="submit" class="btn btn-warning py-2 px-3 border-0 fw-bold" name="admin_registration"
                                value="Sign up">
                            <p class="small fw-bold mt-1 pt-1">Do you already have an account? <a href="admin_login.php"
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
if(isset($_POST['admin_registration'])){
    $adminname = $_POST['admin_name'];
    $email = $_POST['admin_email'];
    $password = $_POST['admin_password'];
    $conf_password = $_POST['conf_admin_password'];
    $image = $_FILES['admin_image']['name'];
    $tmp_image = $_FILES['admin_image']['tmp_name'];
    $admin_ip = getIPAddress();

    // Check username or email already exists
    $check_query = "SELECT * FROM `admin_table` WHERE admin_name='$adminname' OR admin_email='$email'";
    $check_result = mysqli_query($con, $check_query);
    if(mysqli_num_rows($check_result) > 0){
        echo "<script>alert('Adminname or email already exists!')</script>";
    } elseif($password !== $conf_password){
        echo "<script>alert('Passwords do not match!')</script>";
    } else {
        // Hash password
        $hash_password = password_hash($password, PASSWORD_DEFAULT);
        // Move image
        move_uploaded_file($tmp_image, "../images/$image");

        // Insert admin
        $insert_query = "INSERT INTO `admin_table` 
        (admin_name, admin_email, admin_password,admin_image, admin_ip) 
        VALUES ('$adminname','$email','$hash_password','$image','$admin_ip')";
        $insert_result = mysqli_query($con, $insert_query);

        if($insert_result){
            echo "<script>window.open('index.php','_self')</script>";
        }else{
            echo "<script>alert('Registration failed! Try again.')</script>";
        }
    }
}
 