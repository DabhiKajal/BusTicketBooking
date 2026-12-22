<?php
 
 include("connect.php");
 
 $bt_id=$_POST["bt_id"]; 
 $bt_name=$_POST["bt_name"];                       
 $bt_description=$_POST["bt_description"];
 
 
 
 $q="update bus_type_master set bt_name='$bt_name',bt_description='$bt_description' where bt_id='$bt_id'";
 
 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
	 header("location:view_bus_type_detail.php");
 }
 else
 {
	echo "Record Not updated..";
 }
 
 ?>
