<?php

  
 include("connect.php");
 
 $route_name=$_POST["route_name"];
 $route_from_place=$_POST["route_from_place"];
 $route_to_place=$_POST["route_to_place"];
 $route_description=$_POST["route_description"];
 
 

 
 $q="insert into route_master(route_name,route_from_place,route_to_place,route_description)values('$route_name','$route_from_place','$route_to_place','$route_description')";
 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
    header("location:d_view_route_detail.php");
 }
 else
 {
	echo "Record Not inserted..";
 }
 
 


?> 





	
