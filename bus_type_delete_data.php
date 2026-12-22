<?php

 include("connect.php");

 $bt_id=$_GET['bt_id']; 
 
 $q="delete from bus_type_master where bt_id='$bt_id'";
 
 
 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
    header("location:view_bus_type_detail.php");
 }
 else
 {
	echo "Record Not deleted..";
 }
 
?> 