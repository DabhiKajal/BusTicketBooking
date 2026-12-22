<?php 
	include("aheader.php");
?>
<!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
		<form action="bus_type_master_code.php" method="post">
          <h1 class="some_text">BusTypeMaster<span style="color: #32caeb;"></span></h1>
          <div class="mail_section">            
		    
		    <input type="text" class="mail_text" placeholder="Bus Type" name="bt_name" required>
               <textarea  class="massage_box"  placeholder="Bus Description" name="bt_description" required></textarea>
            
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