<?php 
	include("aheader.php");
?>
<!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
          <h1 class="some_text">depomanager<span style="color: #32caeb;"></span></h1>
          <div class="mail_section">
		  <form action="depo_manager_code.php" method="post">
           
		   <input type="Name" class="mail_text" placeholder="Your Name" name="dm_name" required>
		   <textarea  class="massage_box"  placeholder="your address" name="dm_address" required></textarea>
            <input type="Name" class="mail_text" placeholder="your City" name="dm_city" required>
            <input type="number" class="mail_text" placeholder="your pincode" name="dm_pincode" required>
			<input type="text" class="mail_text" placeholder="your depo name" name="dm_deponame" required>
			<input type="text" class="mail_text" placeholder="contactno" name="dm_contactno" required>
            <input type="email" class="mail_text" placeholder="Email" name="dm_email" required>
            <input type="password" class="mail_text" placeholder="password" name="dm_password" required>
            
               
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