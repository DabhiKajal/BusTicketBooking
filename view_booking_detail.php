<?php
    include("aheader.php");
	?>

   <!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
          <h1 class="some_text">View booking detail<span style="color: #32caeb;"></span></h1>
		  <div class="row">
		  <div class="col-md-12">
         <table class="table table-bordered table-responsive">
		 
		 <tr>
		 <th>booking id</th>
		 <th>tt id</th>
		 <th>user id</th>
		 <th>no of adult</th>
		 <th>no of child</th>
		 <th>single lady</th>
		 <th>bookingcurrentday</th>
		 <th>bookingdate</th>
		 <th>totalfair</th>
		 
		 <th>Delete</th>
		 </tr>
		 
		 
		 <?php
		      include("connect.php");
		      $q="select * from booking_master";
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
		 
		 
		 <td><a href="" class="btn btn-danger">delete</a></td>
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