<?php
    include("aheader.php");
	?>

   <!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
          <h1 class="some_text">View Feedback detail<span style="color: #32caeb;"></span></h1>
		  <div class="row">
		  <div class="col-md-9">
         <table class="table table-bordered table-striped">
		 <tr>
		 <th>id</th>
		 <th> message</th>
		 <th> Date</th>
		 <th>username</th>
		 <th>Delete</th>
		 
		
		 </tr>
		 
		 <?php
		      include("connect.php");
		      $q="select * from feedback_master";
			  $res=mysqli_query($cn,$q);
			 while($row=mysqli_fetch_array($res)) 
			 {
		 ?>
		 <tr>
		 <td><?php print $row['feedback_id'];?></td>
		 <td><?php print $row['feedback_message'];?></td>
		 <td><?php print $row['feedback_date'];?></td>
		 <td>
		 <?php 
		     
		   $user_id=$row['user_id'];
		   $q1="select * from user_master where user_id=$user_id";
		   $res1=mysqli_query($cn,$q1);
		   if($row1=mysqli_fetch_array($res1))
		   {
			    print $row1['user_name'];
		   }
		 ?>
		 </td>
		  <td><a href="feedback_delete_data.php?feedback_id=<?php print $row['feedback_id'];?>" class="btn btn-danger">Delete</a></td>
		 
		
		
		 
		
		 </tr>
		 
		 <?php
			 }
		 ?>
		 </table>
		  </div>
		  </div>
        </div>
      </div>
      <!-- contact section end -->
   <?php
    include("footer.php");
	?>