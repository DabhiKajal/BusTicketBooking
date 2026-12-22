
<?php 
	include("aheader.php");
?>
<!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
		<form action="time_table_master_code.php" method="post">
          <h1 class="some_text">Time Table Master<span style="color: #32caeb;"></span></h1>
          <div class="mail_section">
		  
		  <select name="route_id" class="mail_text">
		  <option value="0">SelectRoute</option>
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
		  
		  <select name="bt_id" class="mail_text">
		  <option value="0">Select Bus type </option>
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
		  
		  <select name="dm_id" class="mail_text">
		  <option value="0">Select depo manager</option>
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

            <br><label for="departure_time">Select Arrival time</label><br><input type="time" class="mail_text" placeholder="arrival time" name="arrival_time" required>
            <label for="arrival_time">Select Departure time</label><input type="time" class="mail_text" placeholder="departure time" name="departure_time" required>
            <input type="text" class="mail_text" placeholder="total hours" name="total_hours" required>
            <input type="number" class="mail_text" placeholder="fair charge" name="fair_charge" required>
              
         
			  
          </div>
		  
          <div class="send_bt">
				<div class="send_text"> 
               <button type="submit" class="send_text" name="save">Save</button></div>
				</div>
		</div>
		  </form>
        
  </div>

      <!-- contact section end -->
<?php 
	include("footer.php");
?>