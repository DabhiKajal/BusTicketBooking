<?php
    include("dheader.php");
?>
	
	
<div class="contact_section" style="background:url('images/banner-bg.png');">
<div class="container" >

<div class="row">
			<?php
			include("connect.php");
			$q="select count(*) from bus_type_master";
			$res=mysqli_query($cn,$q);
			if($res)
			{
				$row=mysqli_fetch_row($res);
			?>
              <div class="box_1 col-3"style="margin-top:40px;">
			   <center><img  src="images/bus.jpg" height="60px" width="60px" style="margin:10px;"></center>
                <a href="view_bus_type_detail.php">
                  <h6 class="food_text">BUS TYPE</h6>
				  <p align="center"><?php print $row[0];?></p>
                </div>
				</a>
              
			<?php
			}
			?>
			 
			  
			  <?php
			include("connect.php");
			$q="select count(*) from route_master";
			$res=mysqli_query($cn,$q);
			if($res)
			{
				$row=mysqli_fetch_row($res);
			
			
			?>
          
              <div class="box_1 col-3"style="margin-top:40px;">
			  <center><img  src="images/route1.jpg" height="75px" width="85px"></center>
                <a href="view_route_detail.php">
                  <h6 class="food_text" >ROUTE</h6>
				  <p align="center"><?php print $row[0];?></p>
                </div>
				</a>
              
              <?php
			}
			?>
			  
              <?php
			include("connect.php");
			$q="select count(*) from time_table_master";
			$res=mysqli_query($cn,$q);
			if($res)
			{
				$row=mysqli_fetch_row($res);
			
			
			?>
          
              <div class="box_1 col-3"style="margin-top:40px;">
			   <center><img  src="images/timetable1.jpg" height="80px" width="95px"></center>
                <a href="view_time_table_detail.php">
                  <h6 class="food_text">TIME-TABLE</h6>
				  <p align="center" ><?php print $row[0];?></p>
                </div>
				</a>
             
              <?php
			}
			?>
              </div>
<div class="row">
             <?php
			include("connect.php");
			$q="select count(*) from depo_manager";
			$res=mysqli_query($cn,$q);
			if($res)
			{
				$row=mysqli_fetch_row($res);
			?>
              <div class="box_1 col-3"style="margin-top:40px;">
			   <center><img  src="images/depomanager1.jpg" height="70px" width="85px" style="margin:10px;"></center>
                <a href="view_dm_detail.php">
				
                  <h6 class="food_text">DepoManager</h6>
				  <p align="center"><?php print $row[0];?></p>
                </div>
				</a>
             
              <?php
			}
			?>
			
			<?php
			include("connect.php");
			$q="select count(*) from booking_master";
			$res=mysqli_query($cn,$q);
			if($res)
			{
				$row=mysqli_fetch_row($res);
			?>
          
              <div class="box_1 col-3"style="margin-top:40px;">
			   <center><img  src="images/booking1.jpg" height="65px" width="65px" style="margin:10px;"></center>
                <a href="view_booking_detail.php">
                  <h6 class="food_text">Booking</h6>
				  <p align="center"><?php print $row[0];?></p>
                </div>
				</a>
             
              <?php  
			}
			?>
			
			  <?php
			include("connect.php");
			$q="select count(*) from user_master";
			$res=mysqli_query($cn,$q);
			if($res)
			{
				$row=mysqli_fetch_row($res);
			?>
              <div class="box_1 col-3"style="margin-top:40px;">
			   <center><img  src="images/user.png" height="65px" width="65px" style="margin:10px;"></center>
                <a href="view_user_detail.php">
                  <h6 class="food_text">User</h6>
				  <p align="center"><?php print $row[0];?></p>
                </div>
				</a>
              
              <?php  
			}
			?>   
           
            </div>
        <div class="row">
			<div class="col-3"style="margin-top:20px;height:100px;">
			</div>
			<?php
			include("connect.php");
			$q="select count(*) from feedback_master";
			$res=mysqli_query($cn,$q);
			if($res)
			{
				$row=mysqli_fetch_row($res);
			?>
          
              <div class="box_1 col-4"style="margin-top:40px;">
                <a href="view_feedback_detail.php">
				 <center><img  src="images/feedback.png" height="65px" width="65px" style="margin:15px;"></center>
                  <h6 class="food_text">Feedback</h6>
				  <p align="center"><?php print $row[0];?></p>
               
				</a>
              </div>
              <?php  
			}
			?>
			  
              <div class="col-3"style="margin-top:20px;height:100px;">
			</div>
             
        </div>
			
    </div>
</div>

<?php
include("footer.php");

?>
	
