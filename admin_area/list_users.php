
<style>
tbody td {
  text-align: center !important;
  vertical-align: middle;
}
.product-img {
  width: 80px;
  height: 80px;
  object-fit: cover;
}
</style>

<h3 class="text-center text-success-emphasis fw-bold">All Users</h3>

<?php
$get_users = "SELECT * FROM `user_table`";
$result = mysqli_query($con, $get_users);
$row_count = mysqli_num_rows($result);

if ($row_count == 0) {
    echo "<h2 class='text-danger text-center mt-4'>No Users yet</h2>";
} else {
?>
<table class="table table-bordered mt-4 text-center table-hover">
    <thead class="table-danger fw-bold">
        <tr>
            <td>#</td>
            <td>Username</td>
            <td>User Email</td>
            <td>User Image</td>
            <td>User Address</td>
            <td>User Mobile</td>
            <td>Delete</td>
        </tr>
    </thead>
    <tbody class="table-secondary">
        <?php
        $number = 0;
        while ($row_data = mysqli_fetch_assoc($result)) {
            $user_id = $row_data['user_id'];
            $username = $row_data['username'];
            $user_email = $row_data['user_email'];
            $user_image = $row_data['user_image'];
            $user_address = $row_data['user_address'];
            $user_mobile = $row_data['user_mobile'];
            $number++;
        ?>
        <tr>
            <td><?php echo $number; ?></td>
            <td><?php echo $username; ?></td>
            <td><?php echo $user_email; ?></td>
            <td><img src="../users_area/user_images/<?php echo $user_image; ?>" alt="<?php echo $username; ?>" class="product-img"/></td>
            <td><?php echo $user_address; ?></td>
            <td><?php echo $user_mobile; ?></td>
            <td>
                <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal<?php echo $user_id; ?>">
                    <i class="fa-solid fa-trash-can"></i>
                </a>
            </td>
        </tr>

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteUserModal<?php echo $user_id; ?>" tabindex="-1" aria-labelledby="deleteUserLabel<?php echo $user_id; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <h4>Are you sure you want to delete the user "<span class="text-danger"><?php echo $username; ?></span>"?</h4>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        <a href="index.php?delete_list_users=<?php echo $user_id; ?>" class="btn btn-danger text-light text-decoration-none">Yes</a>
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
