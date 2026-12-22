<?php
 
 include("connect.php");   
 
 $tt_id=$_POST["tt_id"];
 $route_id=$_POST["route_id"];
 $bt_id=$_POST["bt_id"];
 $dm_id=$_POST["dm_id"];
 $departure_time=$_POST["departure_time"];
 $arrival_time=$_POST["arrival_time"];
 $total_hours=$_POST["total_hours"];
 $fair_charge=$_POST["fair_charge"];
 
 
 $q="update time_table_master set route_id='$route_id',bt_id='$bt_id',dm_id='$dm_id',departure_time='$departure_time',arrival_time='$arrival_time',total_hours='$total_hours',fair_charge='$fair_charge' where tt_id='$tt_id'";
 


 $i=mysqli_query($cn,$q);
 

 if($i==1)
 {
	 header("location:d_view_time_table_detail.php");
 }
 else
 {
	echo "Record Not updated..";
 }
 


 ?>
