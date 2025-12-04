<?php

if(isset($_GET['delete_list_order'])){
    $delete_list_order=$_GET['delete_list_order'];
   // echo $delete_order;

   $delete_query="Delete from `user_orders` where order_id=$delete_list_order";
   $result=mysqli_query($con,$delete_query);
   if($result){
    echo "<script>alert('Order list is been Deleted sucessfully')</script>";
    echo "<script>window.open('./index.php?list_orders','_self')</script>";
   }
}

?>