<?php

 include("connect.php");

 $tt_id=$_GET['tt_id']; 
 
 $q="delete from time_table_master where tt_id='$tt_id'";
 
 
 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
	header("location:d_view_time_table_detail.php");
 }
 else
 {
	echo "Record Not deleted..";
 }
 
?> 