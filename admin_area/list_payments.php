
<h3 class="text-center text-success-emphasis fw-bold">All Payments</h3>

<?php
$get_payments = "SELECT * FROM `user_payments`";
$result = mysqli_query($con, $get_payments);
$row_count = mysqli_num_rows($result);

if ($row_count == 0) {
    echo "<h2 class='text-danger text-center mt-4'>No payments received yet</h2>";
} else {
?>
<table class="table table-bordered mt-4 text-center table-hover">
    <thead class="table-danger fw-bold">
        <tr>
            <td>#</td>
            <td>Invoice Number</td>
            <td>Amount</td>
            <td>Payment mode</td>
            <td>Payment Date</td>
            <td>Delete</td>
        </tr>
    </thead>
    <tbody class="table-secondary">
        <?php
        $number = 0;
        while ($row_data = mysqli_fetch_assoc($result)) {
            $order_id = $row_data['order_id'];
            $payment_id = $row_data['payment_id'];
            $invoice_number = $row_data['invoice_number'];
            $amount = $row_data['amount'];
            $payment_mode = $row_data['payment_mode'];
            $date = $row_data['date'];
            $number++;
        ?>
        <tr>
            <td><?php echo $number; ?></td>
            <td><?php echo $invoice_number; ?></td>
            <td><?php echo $amount; ?></td>
            <td><?php echo $payment_mode; ?></td>
            <td><?php echo $date; ?></td>
            <td>
                <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#deletePaymentModal<?php echo $payment_id; ?>">
                    <i class="fa-solid fa-trash-can"></i>
                </a>
            </td>
        </tr>

        <!-- Delete Modal -->
        <div class="modal fade" id="deletePaymentModal<?php echo $payment_id; ?>" tabindex="-1" aria-labelledby="deletePaymentLabel<?php echo $payment_id; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <h4>Are you sure you want to delete the payment with Invoice "<span class="text-danger"><?php echo $invoice_number; ?></span>"?</h4>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        <a href="index.php?delete_list_payments=<?php echo $payment_id; ?>" class="btn btn-danger text-light text-decoration-none">Yes</a>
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
