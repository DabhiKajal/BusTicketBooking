<?php

  
 include("connect.php");
 
 $feedback_message=$_POST["feedback_message"];
 
 $user_id=$_POST["user_id"];
 $cdate=date("d/m/Y");
 $q="insert into feedback_master(feedback_message,user_id,feedback_date)values('$feedback_message','$user_id','$cdate')";
 $i=mysqli_query($cn,$q);

if($i==1)
 {
	 header("location:feedback_message.php");
 }
 else
 {
	echo "Record Not inserted..";
 }
 




?> 