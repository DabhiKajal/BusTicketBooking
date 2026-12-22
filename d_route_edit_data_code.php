<?php

 include("connect.php");

 $route_id=$_POST['route_id']; 
 $route_name=$_POST["route_name"];
 $route_from_place=$_POST["route_from_place"];
 $route_to_place=$_POST["route_to_place"];
 $route_description=$_POST["route_description"];

 
 $q="update route_master set route_name='$route_name',route_from_place='$route_from_place',route_to_place='$route_to_place',route_description='$route_description' where route_id='$route_id'";
 
 
 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
	  header("location:d_view_route_detail.php");
 }
 else
 {
	echo "Record Not updated..";
 }
 
?> 