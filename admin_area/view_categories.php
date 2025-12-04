

<h3 class="text-center text-success-emphasis">All Categories</h3>
<table class="table text-center table-bordered mt-4 table-striped table-hover">
    <thead class="table-info fw-bold">
        <tr>
            <td>#</td>
            <td>Category</td>
            <td>Edit</td>
            <td>Delete</td>
        </tr>
    </thead>
    <tbody class="table-secondary text-dark">
        <?php
        $select_cat = "SELECT * FROM `categories`";
        $result = mysqli_query($con, $select_cat);
        $number = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $category_id = $row['category_id'];
            $category_title = $row['category_title'];
            $number++;
        ?>
        <tr>
            <td><?php echo $number; ?></td>
            <td><?php echo $category_title; ?></td>
            <td>
                <a href='index.php?edit_category=<?php echo $category_id ?>'><i class='fa-solid fa-pen-to-square'></i></a>
            </td>
            <td>
                <a href="#" class="text-danger" data-bs-toggle="modal" data-bs-target="#deleteCategoryModal<?php echo $category_id; ?>">
                    <i class='fa-solid fa-trash-can'></i>
                </a>
            </td>
        </tr>

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteCategoryModal<?php echo $category_id; ?>" tabindex="-1" aria-labelledby="deleteCategoryLabel<?php echo $category_id; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <h4>Are you sure you want to delete "<span class="text-danger"><?php echo $category_title; ?></span>"?</h4>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                        <a href="index.php?delete_category=<?php echo $category_id; ?>" class="btn btn-danger text-light text-decoration-none">Yes</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Modal -->

        <?php 
      } ?>
    </tbody>
</table>
