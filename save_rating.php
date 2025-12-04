

<?php
session_start();
include('./includes/connect.php'); 

// Check if user is logged in
if (!isset($_SESSION['username'])) {

    echo "<h3 style='color:red;text-align:center;'>You must be logged in to submit a rating.</h3>";
    echo "<p style='text-align:center;'><a href='./users_area/user_login.php?'>Login Here</a></p>";
    exit;
}

$username = $_SESSION['username'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['rating']) && intval($_POST['rating']) > 0) {
        $rating = intval($_POST['rating']);

        $insert_query = "INSERT INTO user_reviews (username, rating, review_date) VALUES ('$username', '$rating', NOW())";

        if (mysqli_query($con, $insert_query)) {
            echo "<h3 style='color:green;text-align:center;'>Thank you! Your rating ($rating star) has been saved.</h3>";
            echo "<p style='text-align:center;'><a href='index.php'>Go back</a></p>";
        } else {
            echo "<h3 style='color:red;text-align:center;'>Database Error: " . mysqli_error($con) . "</h3>";
        }
    } else {
        echo "<h3 style='color:red;text-align:center;'>Please select a rating before submitting.</h3>";
    }
}
?>
