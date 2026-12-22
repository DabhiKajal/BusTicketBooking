
<?php 
	include("dheader.php");
?>
<!-- contact section start -->

      <div class="contact_section layout_padding">
        <div class="container">
		
          <h1 class="some_text">Route Edit Data<span style="color:#32caeb;"></span></h1>
          <div class="mail_section"> 
		     <form action="d_route_edit_data_code.php" method="post">
		     <?php
		        include("connect.php");
				$route_id=$_GET['route_id'];
				
				$q="select * from route_master where route_id=$route_id";
				
				
				
				$res=mysqli_query($cn,$q);
				
				if($row=mysqli_fetch_array($res))
				{	
		        ?>  
		            <input type="hidden" value="<?php print $route_id;?>" name="route_id">
		            <input type="text" class="mail_text" value="<?php print $row['route_name'];?>" name="route_name">
		            <input type="text" class="mail_text" value="<?php print $row['route_from_place'];?>" name="route_from_place">
		            <input type="text" class="mail_text" value="<?php print $row['route_to_place'];?>" name="route_to_place">
			        <textarea width="100" rows="4" cols="60" wrap="on" name="route_description"><?php print $row['route_description'];?></textarea>
     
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
		 
        </div>
      
      
      <!-- contact section end -->
<?php 
	include("footer.php");
?>