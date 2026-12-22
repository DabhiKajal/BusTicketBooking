
<?php
    include("aheader.php");
	?>

   <!-- contact section start -->
      <div class="contact_section layout_padding" style="background-color:white;">
        <div class="container">
          <h1 class="some_text">View user detail<span style="color: #32caeb;"></span></h1>
		  <div class="row">
		  <div class="col-md-10">
         <table class="table table-bordered table-striped">
		 
		 <tr>
		 <th>user id</th>
		 <th>user name</th>
		 <th>user address</th>
		 <th>user city</th>
		 <th>user pincode</th>
		 <th>user email</th>
		 <th>user password</th>
		 <th>user mobile</th>
		 <th>user gender</th>
		 <th>Delete</th>
		 
		 </tr>
		 
		 
		 <?php
		      include("connect.php");
		      $q="select * from user_master";
			  $res=mysqli_query($cn,$q);
			 while($row=mysqli_fetch_array($res)) 
			 {
		 ?>
		 <tr>
		 <td><?php print $row['user_id'];?></td>
		 <td><?php print $row['user_name'];?></td>
		 <td><?php print $row['user_address'];?></td>
		 <td><?php print $row['user_city'];?></td>
		 <td><?php print $row['user_pincode'];?></td>
		 <td><?php print $row['user_email'];?></td>
		 <td><?php print $row['user_password'];?></td>
		 <td><?php print $row['user_mobile'];?></td>
		 <td><?php print $row['select_gender'];?></td>
		 
		 <td><a href="user_delete_data.php?user_id=<?php print $row['user_id'];?>" class="btn btn-danger">Delete</a></td>  
		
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