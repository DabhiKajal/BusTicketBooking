<?php
    include("aheader.php");
	?>

   <!-- contact section start -->
      <div class="contact_section layout_padding" style='background-color:white;'>
        <div class="container">
          <h1 class="some_text">bustype view<span style="color: #32caeb;"></span></h1>
		  <div class="row">
		  <div class="col-md-12">
		  
         <table class="table table-bordered table-striped">
		 
		 <tr >
		 <th>id</th>
		 <th>name</th>
		 <th>description</th>
		 
		 <th>Edit</th>
		 <th>Delete</th>
		 </tr>
		 
		 
		 <?php
		      include("connect.php");
		      $q="select * from bus_type_master";
			  $res=mysqli_query($cn,$q);
			 while($row=mysqli_fetch_array($res)) 
			
		{
		
		 ?>
		 <tr>
		 <td><?php print $row['bt_id'];?></td>                                      
		 <td><?php print $row['bt_name'];?></td>
		 <td><?php print $row['bt_description'];?></td>
		
		 <td><a href="bus_type_edit_data.php?bt_id=<?php print $row['bt_id'];?>" class="btn btn-success">Edit</a></td>
		 <td><a href="bus_type_delete_data.php?bt_id=<?php print $row['bt_id'];?>" class="btn btn-danger">Delete</a></td>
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