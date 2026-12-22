<?php 
	include("aheader.php");
?>
<!-- contact section start -->
    
      <div class="contact_section layout_padding">
        <div class="container">
		 
          <h1 class="some_text">User Registration<span style="color: #32caeb;"></span></h1>
          <div class="mail_section">
		  <form action="user_edit_data_code.php" method="post" >
		        <?php
		        include("connect.php");
				$user_id=$_GET['user_id'];
				
				$q="select * from user_master where user_id=$user_id";
				
				$res=mysqli_query($cn,$q);
				
				if($row=mysqli_fetch_array($res))
				{	
		        ?>  
		              <input type="hidden"  name="user_id" value="<?php print $user_id;?>">
                      <input type="Name" class="mail_text" value="<?php print $row['user_name'];?>" name="user_name" required>
			          <textarea name="user_address" rows="4" cols="60" wrap="on" required><?php print $row['user_address'];?></textarea>
                      <input type="Name" class="mail_text" value="<?php print $row['user_city'];?>" name="user_city"required>	
                      <input type="number" class="mail_text" value="<?php print $row['user_pincode'];?>" name="user_pincode" required>
                      <input type="email" class="mail_text" value="<?php print $row['user_email'];?>" name="user_email" required>
                      <input type="password" class="mail_text" value="<?php print $row['user_password'];?>" name="user_password" required>
                      <input type="text" class="mail_text" value="<?php print $row['user_mobile'];?>" name="user_mobile" required>
                          <div class="form-group">
                              <select class="form-control" style='border:1px solid black;' name="select_gender" >
                                <option>SelectGender</option>
                                <option>Men</option>
                                <option>Women</option>
                                <option>Transgrnder</option>
                              </select>
                            </div>
			          	   <div class="send_bt">
                        <input type="submit" name="submit" value="save">
                    </div>
               <?php
				}
				?>
		</form>
				 </div>
        </div>
      </div>
      <div class="subscribe_section">
        <div class="container">
          <div class="subscribe_main">
            <div class="subscribe_left">
              <h1 class="Subscribe_text">Subscribe Now</h1>
            </div>
            <div class="subscribe_middle">
              <input type="text" class="Enter_text" placeholder="Enter your email" name="Enter your email">
            </div>
            <div class="subscribe_right">
              <div class="subscribe_bt"><a href="#">Subscribe</a></div>
            </div>
          </div>
        </div>
      </div>
	  
      <!-- contact section end -->
<?php 
	include("footer.php");
?>