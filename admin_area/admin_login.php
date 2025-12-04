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
    <title>Admin Login</title>

    <!-- bootstrap css link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
    
    <style>
        body { overflow:hidden; }
    </style>
</head>
<body class="bg-secondary text-light">
    <div class="container-fluid m-5">
        <h2 class="text-center">Admin Login</h2>
        <p class="text-center text-warning mb-4">Already have an account? Login now!</p>
        <div class="row d-flex justify-content-center">
            <div class="col-lg-6 col-xl-5">
                <img src="../images/adminlog.jpg" alt="Admin Login" class="img-fluid">
            </div>
            <div class="col-lg-6 col-xl-5 my-4">
                <form action="" method="post">
                    <div class="form-outline">
                        <label for="username" class="form-label mb-1">Username</label>
                        <input type="text" id="username" name="admin_name" placeholder="Enter your admin name" required class="form-control mb-2">
                    </div>
                    <div class="form-outline">
                        <label for="password" class="form-label mb-1">Password</label>
                        <input type="password" id="password" name="admin_password" placeholder="Enter your password" required class="form-control mb-2">
                    </div>
                    <div>
                        <input type="submit" class="btn btn-warning py-2 mt-2 px-3 border-0 fw-bold" name="admin_login" value="Sign in"> 
                        <p class="small fw-bold mt-1 pt-1">
                            Don't have an account? 
                            <a href="admin_registration.php" class="text-warning">Register</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>



<?php
// PHP Login code
if (isset($_POST['admin_login'])) {
    $username = mysqli_real_escape_string($con, $_POST['admin_name']);
    $password = $_POST['admin_password'];

    // Change admin_name 
    $query = "SELECT * FROM `admin_table` WHERE admin_name='$username'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['admin_password'])) {
            $_SESSION['admin_email'] = $row['admin_email'];
            $_SESSION['admin_name'] = $row['admin_name'];
            $_SESSION['admin_id'] = $row['admin_id']; 
            
            $user_ip = getIPAddress();

            echo "<script>alert('Login Successful!');</script>";
            echo "<script>window.open('index.php','_self');</script>";
        } else {
            echo "<script>alert('Invalid password!');</script>";
        }
    } else {
        echo "<script>alert('Admin name not found!');</script>";
    }
}
?>
