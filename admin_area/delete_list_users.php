
<?php

if(isset($_GET['delete_list_users'])){
    $delete_list_users=$_GET['delete_list_users'];
   // echo $delete_list_users;

   $delete_query="Delete from `user_table` where user_id=$delete_list_users";
   $result=mysqli_query($con,$delete_query);
   if($result){
    echo "<script>alert('Users list is been Deleted sucessfully')</script>";
    echo "<script>window.open('./index.php?list_users','_self')</script>";
   }
}

?>