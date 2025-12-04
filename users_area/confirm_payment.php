
<?php
// connect file
include('../includes/connect.php'); 
session_start();

// Get order_id from GET or POST
$order_id = $_GET['order_id'] ?? $_POST['order_id'] ?? null;

if(!$order_id){
    die("No order specified.");
}

// Fetch order details
$select_data = "SELECT * FROM `user_orders` WHERE order_id=$order_id";
$result = mysqli_query($con, $select_data);
if(!$result){
    die("Query failed: " . mysqli_error($con));
}

$row_fetch = mysqli_fetch_assoc($result);
$invoice_number = $row_fetch['invoice_number'];
$amount_due = $row_fetch['amount_due'];

// Handle form submission
if(isset($_POST['confirm_payment'])){
    $order_id = $_POST['order_id'];
    $invoice_number = $_POST['invoice_number'];
    $amount = $_POST['amount'];
    $payment_mode = $_POST['payment_mode'];

    // Insert payment
    $insert_query = "INSERT INTO `user_payments` (order_id, invoice_number, amount, payment_mode) 
                     VALUES ($order_id, $invoice_number, $amount, '$payment_mode')";
    $result_insert = mysqli_query($con, $insert_query);
    if(!$result_insert){
        die("Payment insert failed: " . mysqli_error($con));
    }

    // Update order status
    $update_orders = "UPDATE `user_orders` SET order_status='Complete' WHERE order_id=$order_id";
    $update_result = mysqli_query($con, $update_orders);
    if(!$update_result){
        die("Order update failed: " . mysqli_error($con));
    }

    // Success message and redirect
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Payment Success</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head>
    <body class='bg-secondary d-flex justify-content-center align-items-center' style='height:100vh;'>
        <div class='text-center text-light'>
            <h3>Payment Completed Successfully!</h3>
            <p>Redirecting to your orders...</p>
        </div>
        <script>
            setTimeout(function(){
                window.location.href='profile.php?my_orders';
            }, 2000);
        </script>
    </body>
    </html>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary">
    <div class="container my-5">
        <h1 class="text-center text-light">Confirm Payment</h1>
        <form action="" method="post">
            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
            <div class="form-outline my-4 text-center w-50 m-auto">
                <input type="text" class="form-control w-50 m-auto" name="invoice_number" value="<?php echo $invoice_number; ?>" readonly>
            </div>
            <div class="form-outline my-4 text-center w-50 m-auto">
                <label class="text-light mb-2 fs-5">Amount</label>
                <input type="text" class="form-control w-50 m-auto" name="amount" value="<?php echo $amount_due; ?>" readonly>
            </div>
            <div class="form-outline my-4 text-center w-50 m-auto">
                <select name="payment_mode" class="form-select w-50 m-auto">
                    <option value="Cash on Delivery">Cash on Delivery</option>
                    <!-- Add more payment modes here if needed -->
                </select>
            </div>
            <div class="form-outline my-4 text-center w-50 m-auto">
                <input type="submit" class="bg-info py-2 px-3 border-0 text-light" value="Confirm Payment" name="confirm_payment">
            </div>
        </form>
    </div>
</body>
</html>
