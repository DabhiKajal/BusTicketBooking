<?php
include("connect.php");
$user_id=$_POST['user_id'];
$tt_id=$_POST['tt_id'];
$adult=$_POST['adult'];
$child=$_POST['child'];
$single_lady=isset($_POST['single_lady'])?1:0;
    
$booking_day=$_POST['booking_day'];

 $cdate=date("Y-m-d");
   
	$q11="select * from time_table_master where tt_id=$tt_id";
	$res11=mysqli_query($cn,$q11);
	if($row11=mysqli_fetch_array($res11))
	{
		$fair_charge=$row11['fair_charge'];
	}
	
	$adult_fair=$adult*$fair_charge;
	
	$child_fair=($child*$fair_charge)/2;
	
	$total_fair=$adult_fair+$child_fair;
	
$q="insert into booking_master(user_id,tt_id,adult,child,single_lady,booking_day,booking_date,total_fair)values('$user_id','$tt_id','$adult','$child','$single_lady','$booking_day','$cdate','$total_fair')";
mysqli_query($cn,$q);

header("location:thankyou.php");



 


?>