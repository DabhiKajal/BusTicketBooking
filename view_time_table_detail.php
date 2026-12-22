<?php
    include("aheader.php");
	?>

   <!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
          <h1 class="some_text">View time table detail<span style="color: #32caeb;"></span></h1>
		  <div class="row">
		  <div class="col-md-12" >
         <table class="table table-bordered table-striped" >
		 <tr>
		 <th>id</th>
		 <th>route</th>
		 <th>bustype</th>
		 <th>depomanager</th>
		 
		 <th>arrival time</th>
		 <th>departure time</th>
		 <th>total hours</th>
		 <th>fair charge</th>
		 <th>Edit</th>
		 <th>Delete</th>
		 </tr>
		 
		 
		 <?php
		      include("connect.php");
		      $q="select * from time_table_master";
			  $res=mysqli_query($cn,$q);
			 while($row=mysqli_fetch_array($res)) 
			 {
		 ?>
		 <tr>
		 <td><?php print $row['tt_id'];?></td>
		 
		 <td>
		 <?php 
		   $route_id=$row['route_id'];
		   $q1="select * from route_master where route_id=$route_id";
		   $res1=mysqli_query($cn,$q1);
		   if($row1=mysqli_fetch_array($res1))
		   {
			    print $row1['route_name'];
		   }
		 ?>
		 </td>
		 
		 
		<td>
		 <?php   
		   $bt_id=$row['bt_id'];
		   $q2="select * from bus_type_master where bt_id=$bt_id";
		   $res2=mysqli_query($cn,$q2);
		   if($row2=mysqli_fetch_array($res2))
		   {
			     print $row2['bt_name'];
		   }     
		 ?>
		 </td> 
		   
		   <td>
		 <?php   
		   $dm_id=$row['dm_id'];
		   $q3="select * from depo_manager where dm_id=$dm_id";
		   $res3=mysqli_query($cn,$q3);
		   if($row3=mysqli_fetch_array($res3))
		   {
			     print $row3['dm_name'];
		   }     
		 ?>
		 </td> 
		 
		
		 
		 
		 <td><?php print $row['arrival_time'];?></td>
		 <td><?php print $row['departure_time'];?></td>
		 <td><?php print $row['total_hours'];?></td>
		 <td><?php print $row['fair_charge'];?></td>
		 
		
		 
		 <td><a href="time_table_edit_data.php?tt_id=<?php print $row['tt_id'];?> " class="btn btn-success"><i class="fa fa-edit" style="margin-right:5px;"></i>Edit</a></td>
		 <td><a href="time_table_delete_data.php?tt_id=<?php print $row['tt_id'];?> " class="btn btn-danger"><i class="fa fa-trash-o" style="margin-right:5px;"></i>Delete</a></td>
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