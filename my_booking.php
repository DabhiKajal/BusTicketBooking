<?php
    include("rheader.php");
	?>

   <!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
          <h1 class="some_text">View booking detail<span style="color: #32caeb;"></span></h1>
		  <div class="row">
		  <div class="col-md-12">
         <table class="table table-bordered table-responsive">
		 
		 <tr>
		 <th>Booking ID</th>
		 <th>Time Table ID</th>
		 <th>User id</th>
		 <th>no of adult</th>
		 <th>no of child</th>
		 <th>single lady</th>
		 <th>Booking Current Day</th>
		 <th>Booking Date</th>
		 <th>Total Fair</th>
		 
		 </tr>
		 
		 
		 <?php
		      include("connect.php");
		      $q="select * from booking_master where user_id=$user_id";
			  $res=mysqli_query($cn,$q);
			  
			 while($row=mysqli_fetch_array($res)) 
			 {
		 ?>
		 <tr>
		 
		 <td><?php print $row['booking_id'];?></td>
		 <td><?php print $row['tt_id'];?></td>
		 <td><?php print $row['user_id'];?></td>
		 <td><?php print $row['adult'];?></td>
		 <td><?php print $row['child'];?></td>
		 <td><?php print $row['single_lady'];?></td>
		 <td><?php print $row['booking_day'];?></td>
		 <td><?php print $row['booking_date'];?></td>
		 <td><?php print $row['total_fair'];?></td>
		 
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