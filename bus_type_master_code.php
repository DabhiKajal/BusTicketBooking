<?php
 
 include("connect.php");
 
 $bt_name=$_POST["bt_name"];                       
 $bt_description=$_POST["bt_description"];
 
 
 
 $q="insert into bus_type_master(bt_name,bt_description)values('$bt_name','$bt_description')";
 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
    header("location:view_bus_type_detail.php");
 }
 else
 {
	echo "Record Not inserted..";
 }
 
