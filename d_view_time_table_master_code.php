<?php
 
 include("connect.php");
 
 $route_id=$_POST["route_id"];                       
 $bt_id=$_POST["bt_id"];                       
 $departure_time=$_POST["departure_time"];
 $arrival_time=$_POST["arrival_time"];
 $total_hours=$_POST["total_hours"];
 $fair_charge=$_POST["fair_charge"];
 $dm_id=$_POST["dm_id"];
 
 $q="insert into time_table_master(route_id,bt_id,departure_time,arrival_time,total_hours,fair_charge,dm_id)values('$route_id','$bt_id','$departure_time','$arrival_time','$total_hours','$fair_charge','$dm_id')";
 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
    header("location:d_view_time_table_detail.php");
 }
 else
 {
	echo "Record Not inserted..";
 }
 
?>