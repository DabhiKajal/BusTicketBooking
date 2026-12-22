<?php
 
 include("connect.php");
 
 $dm_name=$_POST["dm_name"];
 $dm_city=$_POST["dm_address"];
 $dm_address=$_POST["dm_city"];
 $dm_pincode=$_POST["dm_pincode"];
 $dm_deponame=$_POST["dm_deponame"];
 $dm_contactno=$_POST["dm_contactno"];
 $dm_email=$_POST["dm_email"];
 $dm_password=$_POST["dm_password"];
 
 
 $q="insert into depo_manager(dm_name,dm_address,dm_city,dm_pincode,dm_deponame,dm_contactno,dm_email,dm_password)values('$dm_name','$dm_address','$dm_city','$dm_pincode','$dm_deponame','$dm_contactno','$dm_email','$dm_password')";
 
 
$i=mysqli_query($cn,$q);
 
if($i==1)
 {
    header("location:view_dm_detail.php");
 }
 else
 {
	echo "Record Not inserted..";
 }
 
