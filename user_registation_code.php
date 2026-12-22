<?php
 
 include("connect.php");
 
 $user_name=$_POST["user_name"];
 $user_address=$_POST["user_address"];
 $user_city=$_POST["user_city"];
 $user_pincode=$_POST["user_pincode"];
 $user_mobile=$_POST["user_mobile"];
 $user_email=$_POST["user_email"];
 $user_password=$_POST["user_password"];
 $select_gender=$_POST["select_gender"];
 
 $q="insert into user_master(user_name,user_address,user_city,user_pincode,user_mobile,user_email,user_password,select_gender)values('$user_name','$user_address','$user_city','$user_pincode','$user_mobile','$user_email','$user_password','$select_gender')";
 

 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
    header("location:view_user_detail.php");
 }
 else
 {
	echo "Record Not deleted..";
 }
 










?>