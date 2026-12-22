<?php 
	include("dheader.php");
?> 
                                            			
<!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
		<form action="d_route_master_code.php" method="post">
          <h1 class="some_text">Route Master<span style="color: #32caeb;"></span></h1>
          <div class="mail_section">                
		    <input type="text" class="mail_text" placeholder="Route name" name="route_name" required>
		    <input type="text" class="mail_text" placeholder="Route - from - place" name="route_from_place" required>
		    <input type="text" class="mail_text" placeholder="Route - to - place" name="route_to_place" required>
			<textarea  class="massage_box"  placeholder="Route description" name="route_description" required></textarea>
             
          </div>
         <div class="send_bt">
				<div class="send_text"> 
               <button type="submit" class="send_text" name="save">Save</button></div>
				</div>
		  </form>
        </div>
      </div>
     
      <!-- contact section end -->
<?php 
	include("footer.php");
?>