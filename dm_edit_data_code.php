<?php
 
 include("connect.php");
 
 $dm_id=$_POST["dm_id"];
 $dm_name=$_POST["dm_name"];
 $dm_address=$_POST["dm_address"];
 $dm_city=$_POST["dm_city"];
 $dm_pincode=$_POST["dm_pincode"];
 $dm_depo_name=$_POST["dm_depo_name"];
 $dm_contact_no=$_POST["dm_contact_no"];
 $dm_email=$_POST["dm_email"];
 $dm_password=$_POST["dm_password"];
 
 $q="update depo_manager set dm_name='$dm_name',dm_address='$dm_address',dm_city='$dm_city',dm_pincode='$dm_pincode',dm_depo_name='$dm_depo_name',dm_contact_no='$dm_contact_no',dm_email='$dm_email',dm_password='$dm_password' where dm_id='$dm_id'";
 

 
 $i=mysqli_query($cn,$q);
 
if($i==1)
 {
	 header("location:view_dm_detail.php");
 }
 else
 {
	echo "Record Not updated..";
 }
 
 ?>