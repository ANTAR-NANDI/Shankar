

<h3 class="text-center text-success-emphasis fw-bold">All Orders</h3>

<?php
$get_orders = "SELECT * FROM `user_orders`";
$result = mysqli_query($con, $get_orders);
$row_count = mysqli_num_rows($result);

if ($row_count == 0) {
    echo "<h2 class='text-danger text-center mt-4'>No orders</h2>";
} else {
?>
<table class="table table-bordered mt-4 text-center table-hover">
    <thead class="table-danger fw-bold">
        <tr>
            <td>#</td>
            <td>Due Amount</td>
            <td>Invoice Number</td>
            <td>Total Products</td>
            <td>Order Date</td>
            <td>Status</td>
            <td>Delete</td>
        </tr>
    </thead>
    <tbody class="table-secondary">
        <?php
        $number = 0;
        while ($row_data = mysqli_fetch_assoc($result)) {
            $order_id = $row_data['order_id'];
            $user_id = $row_data['user_id'];
            $amount_due = $row_data['amount_due'];
            $invoice_number = $row_data['invoice_number'];
            $total_products = $row_data['total_products'];
            $order_date = $row_data['order_date'];
            $order_status = $row_data['order_status'];
            $number++;
        ?>
        <tr>
            <td><?php echo $number; ?></td>
            <td><?php echo $amount_due; ?></td>
            <td><?php echo $invoice_number; ?></td>
            <td><?php echo $total_products; ?></td>
            <td><?php echo $order_date; ?></td>
            <td><?php echo $order_status; ?></td>
            <td>
                <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#deleteOrderModal<?php echo $order_id; ?>">
                    <i class="fa-solid fa-trash-can"></i>
                </a>
            </td>
        </tr>

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteOrderModal<?php echo $order_id; ?>" tabindex="-1" aria-labelledby="deleteOrderLabel<?php echo $order_id; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <h4>Are you sure you want to delete this order with Invoice "<span class="text-danger"><?php echo $invoice_number; ?></span>"?</h4>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        <a href="index.php?delete_list_order=<?php echo $order_id; ?>" class="btn btn-danger text-light text-decoration-none">Yes</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Modal -->

        <?php
        }
        ?>
    </tbody>
</table>
<?php
}
?>
