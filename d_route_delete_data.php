<?php

 include("connect.php");

 $route_id=$_GET['route_id']; 
 
 $q="delete from route_master where route_id='$route_id'";
 
 
 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
	header("location:d_view_route_detail.php");
 }
 else
 {
	echo "Record Not deleted..";
 }
 
?> 