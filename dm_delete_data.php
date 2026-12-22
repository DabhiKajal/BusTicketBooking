<?php
 
 include("connect.php");
 
 $dm_id=$_GET["dm_id"];
 
 $q="delete from depo_manager where dm_id='$dm_id'";
 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
	header("location:view_dm_detail.php");
 }
 else
 {
	echo "Record Not Deleted..";
 }
 
 ?>