
<?php

if(isset($_GET['delete_list_payments'])){
    $delete_list_payment=$_GET['delete_list_payments'];
   // echo $delete_list_payments;

   $delete_query="Delete from `user_payments` where payment_id=$delete_list_payment";
   $result=mysqli_query($con,$delete_query);
   if($result){
    echo "<script>alert('Payment list is been Deleted sucessfully')</script>";
    echo "<script>window.open('./index.php?list_payments','_self')</script>";
   }
}

?>