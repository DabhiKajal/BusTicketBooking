
<?php 
	include("aheader.php");
?>
<!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
		
          <h1 class="some_text">Time Table Master<span style="color: #32caeb;"></span></h1>
          <div class="mail_section">
		    <form action="d_time_table_editdata_code.php" method="post">
		  
		  <?php
		        include("connect.php");
				$tt_id=$_GET['tt_id'];
				
				$q="select * from time_table_master where tt_id=$tt_id";
				
				
				
				$res=mysqli_query($cn,$q);
				
				if($row=mysqli_fetch_array($res))
				{	
		        ?>  
		          <input type="hidden" value="<?php print $tt_id;?>" name="tt_id">
		  
		  
		  <select class="mail_text" name="route_id" value="<?php print $route_id;?>">
		  <option value="0">select route</option>
		  <?php include("connect.php");
		  $q="select * from route_master";
		  $res=mysqli_query($cn,$q);
		  while($row=mysqli_fetch_array($res))
		  {
		  ?>
		  <option value="<?php print $row['route_id'];?>">
		  <?php print $row['route_name'];?></option>
		  <?php
		  }
		  ?>
		  </select><br>
		  
		 
		  <select class="mail_text" name="bt_id" value="<?php print $bt_id;?>">
		  <option value="0">select bustype</option>
		  <?php include("connect.php");
		  $q="select * from bus_type_master";
		  $res=mysqli_query($cn,$q);
		  while($row=mysqli_fetch_array($res))
		  {
		  ?>
		  <option value="<?php print $row['bt_id'];?>">
		  <?php print $row['bt_name'];?></option>
		  <?php
		  }
		  ?>
		  </select><br>
		  
		  
		   <select class="mail_text" name="dm_id" value="<?php print $dm_id;?>">
		  <option value="0">select Depomanager</option>
		  <?php include("connect.php");
		  $q="select * from depo_manager";
		  $res=mysqli_query($cn,$q);
		  while($row=mysqli_fetch_array($res))
		  {
		  ?>
		  <option value="<?php print $row['dm_id'];?>">
		  <?php print $row['dm_name'];?></option>
		  <?php
		  }
		  ?>
		  </select><br>
		  
            <label for="arrival_time">Select Arrival time</label><input type="time" class="mail_text" value="<?php print $row['arrival_time'];?>" name="arrival_time"><br>
            <label for="departure_time">Select Departure time</label><input type="time" class="mail_text" value="<?php print $row['departure_time'];?>" name="departure_time"><br>
            
            <input type="number"  class="mail_text" value="<?php print $row['total_hours'];?>" name="total_hours" placeholder="total hours">
            <input type="number" class="mail_text" placeholder="Fair charge" value="<?php print $row['fair_charge'];?>" name="fair_charge">
               
          </div>
		  
          <div class="send_bt">
		  <div class="send_text">
             <button type="submit" class="send_text" name="save">Save</button></div>
			 </div>
			    <?php
				}
				?>
			 </form>
        </div>
	  </div>
    
      
      <!-- contact section end -->
<?php 
	include("footer.php");
?>