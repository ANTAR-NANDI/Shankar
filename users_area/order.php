
<?php
// connect file
include('../includes/connect.php'); 
include('../functions/common_function.php');

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
}


// getting total items and total price of all items
$get_ip_address = getIPAddress();
$total_price = 0;
$cart_query_price = "SELECT * FROM `cart_details` WHERE ip_address='$get_ip_address'";
$result_cart_price = mysqli_query($con, $cart_query_price);
$count_products = mysqli_num_rows($result_cart_price);

$invoice_number = mt_rand();
$status = 'pending';

// Array to store cart items for pending orders
$cart_items = [];

while($row_price = mysqli_fetch_array($result_cart_price)){
    $product_id = $row_price['product_id'];
    $quantity = $row_price['quantity'] > 0 ? $row_price['quantity'] : 1;

    $select_product = "SELECT * FROM `products` WHERE product_id='$product_id'";
    $run_price = mysqli_query($con, $select_product);
    $row_product_price = mysqli_fetch_array($run_price);

    $product_price = $row_product_price['product_price'];
    $total_price += $product_price * $quantity;

    // Store item for pending orders
    $cart_items[] = [
        'product_id' => $product_id,
        'quantity' => $quantity
    ];
}

// Insert into user_orders
$insert_orders = "INSERT INTO `user_orders` 
(user_id, amount_due, invoice_number, total_products, order_date, order_status) 
VALUES ($user_id, $total_price, $invoice_number, $count_products, NOW(), '$status')";
$result_query = mysqli_query($con, $insert_orders);

if($result_query){
    // Insert into order_pending for each cart item
    foreach($cart_items as $item){
        $insert_pending_orders = "INSERT INTO `order_pending` 
        (user_id, invoice_number, product_id, quantity, order_status) 
        VALUES ($user_id, $invoice_number, {$item['product_id']}, {$item['quantity']}, '$status')";
        mysqli_query($con, $insert_pending_orders);
    }

    // Delete items from cart
    $empty_cart = "DELETE FROM `cart_details` WHERE ip_address='$get_ip_address'";
    mysqli_query($con, $empty_cart);

    // Alert and redirect AFTER everything
    echo "<script>alert('Orders are submitted successfully')</script>";
    echo "<script>window.open('profile.php','_self')</script>";
}
?>
