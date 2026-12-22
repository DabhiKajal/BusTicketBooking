<?php
    include("aheader.php");
	?>

   <!-- contact section start -->
      <div class="contact_section layout_padding" style='background-color:white;'>
        <div class="container">
          <h1 class="some_text">View depo manager detail<span style="color: #32caeb;"></span></h1>
		  <div class="row">
		  <div class="col-md-12">
         <table class="table table-bordered table-striped">
		 <tr>
		 <th>id</th>
		 <th>name</th>
		 <th>address</th>
		 <th>city</th>
		 <th>pincode</th>
		 <th>contact</th>
		 <th>email</th>
		 <th>password</th>
		 <th>Edit</th>
		 <th>Delete</th>
		 </tr>
		 
		 <?php
		      include("connect.php");
		      $q="select * from depo_manager";
			  $res=mysqli_query($cn,$q);
			 while($row=mysqli_fetch_array($res)) 
			 {
		 ?>
		 <tr>
		 <td><?php print $row['dm_id'];?></td>
		 <td><?php print $row['dm_name'];?></td>
		 <td><?php print $row['dm_address'];?></td>
		 <td><?php print $row['dm_city'];?></td>
		 <td><?php print $row['dm_pincode'];?></td>
		 <td><?php print $row['dm_contactno'];?></td>
		 <td><?php print $row['dm_email'];?></td>
		 <td><?php print $row['dm_password'];?></td>
		
		 <td><a href="dm_edit_data.php?dm_id=<?php print $row['dm_id'];?>" class="btn btn-success">Edit</a></td>
		 <td><a href="dm_delete_data.php?dm_id=<?php print $row['dm_id'];?>" class="btn btn-danger">Delete</a></td>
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