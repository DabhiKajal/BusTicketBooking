<?php
 
 include("connect.php");
 
 $user_id=$_GET['user_id'];
 
 $q="delete from user_master where user_id='$user_id'";
 
 $i=mysqli_query($cn,$q);
 
 if($i==1)
 {
	header("location:view_user_detail.php");
 }
 else
 {
	echo "record not deleted..";
 }

?>