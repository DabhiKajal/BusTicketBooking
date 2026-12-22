<?php 
	include("vheader.php");
?>
<!-- contact section start -->
    
      <div class="contact_section layout_padding">
        <div class="container">
		 
          <h1 class="some_text">User Registration<span style="color: #32caeb;"></span></h1>
          <div class="mail_section">
		  <form action="user_registation_code.php" method="post">
            <input type="Name" class="mail_text" placeholder="Your Name" name="user_name" required>
			<textarea  class="massage_box"  placeholder="address" name="user_address" required></textarea>
			
            <input type="Name" class="mail_text" placeholder="your City" name="user_city" required>	
            <input type="number" class="mail_text" placeholder="your pincode" name="user_pincode" required>
            <input type="email" class="mail_text" placeholder="Email" name="user_email" required>
            <input type="password" class="mail_text" placeholder="password" name="user_password" required>
            <input type="text" class="mail_text" placeholder="mobile no" name="user_mobile" required>
            
                <div class="form-group">
                    <select class="form-control" id="" style='border:1px solid black;' name="select_gender" >
                      <option>SelectGender</option>
                      <option>Men</option>
                      <option>Women</option>
                     
                      
                    </select>
                  </div>
               
          </div>
            <div class="send_bt">
				<div class="send_text"> 
               <button type="submit"  name="save">Save</button></div>
        </div>
      </div>
      
	  </form>
      <!-- contact section end -->
<?php 
	include("footer.php");
?>