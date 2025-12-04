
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

<h3 class="text-center text-info-emphasis">All Products</h3>
<table class="table table-bordered mt-4 text-center table-striped table-hover">
  <thead class="table-info">
    <tr>
      <th>Product ID</th>
      <th>Product Title</th>
      <th>Product Image</th>
      <th>Product Price</th>
      <th>Total</th>
      <th>Status</th>
      <th>Edit</th>
      <th>Delete</th>
    </tr>
  </thead>
  <tbody class="table-secondary">
    <?php
    $get_products = "SELECT * FROM `products`";
    $number = 0;
    $result = mysqli_query($con, $get_products);
    while ($row = mysqli_fetch_assoc($result)) {
      $product_id = $row['product_id'];
      $product_title = $row['product_title'];
      $product_image1 = $row['product_image1'];
      $product_price = $row['product_price'];
      $status = $row['status'];
      $number++;

      // count orders for this product
      $get_count = "SELECT * FROM `order_pending` WHERE product_id=$product_id";
      $result_count = mysqli_query($con, $get_count);
      $rows_count = mysqli_num_rows($result_count);
    ?>
      <tr class="text-center">
        <td><?php echo $number; ?></td>
        <td><?php echo $product_title; ?></td>
        <td><img src="./product_images/<?php echo $product_image1; ?>" class="product-img mx-auto d-block" /></td>
        <td><?php echo $product_price; ?> /-</td>
        <td><?php echo $rows_count; ?></td>
        <td><?php echo $status; ?></td>
        <td>
          <a href="index.php?edit_products=<?php echo $product_id; ?>"><i class="fa-solid fa-pen-to-square"></i></a>
        </td>
        <td>
          <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $product_id; ?>">
            <i class="fa-solid fa-trash-can"></i>
          </a>
        </td>
      </tr>

      <!-- Delete Modal -->
      <div class="modal fade" id="deleteModal<?php echo $product_id; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $product_id; ?>" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-body text-center">
              <h4>Are you sure you want to delete "<span class="text-danger"><?php echo $product_title; ?></span>"?</h4>
            </div>
            <div class="modal-footer justify-content-center">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
              <a href="index.php?delete_product=<?php echo $product_id; ?>" class="btn btn-danger text-light text-decoration-none">Yes</a>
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
