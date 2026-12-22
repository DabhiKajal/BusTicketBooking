<?php
 
 include("connect.php");
 
 $feedback_id=$_GET['feedback_id'];
 
 $q="delete from feedback_master where feedback_id='$feedback_id'";
 
 $i=mysqli_query($cn,$q);
 
 if($i==1)
 {
	header("location:view_feedback_detail.php");
 }
 else
 {
	echo "Record Not Deleted..";
 }

?>