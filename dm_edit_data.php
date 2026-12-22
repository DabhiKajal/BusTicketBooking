<?php 
	include("aheader.php");
?>

<!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
		
		  <h1 class="some_text">Depo manager<span style="color: #32caeb;"></span></h1>
          <div class="mail_section">
		  <form action="dm_editdata_code.php" method="post">
              <?php
		        include("connect.php");
				$dm_id=$_GET['dm_id'];
				
				$q="select * from depo_manager where dm_id=$dm_id";
				
				
				
				$res=mysqli_query($cn,$q);
				
				if($row=mysqli_fetch_array($res))
				{	
		       ?>  
		          <input type="hidden" value="<?php print $dm_id;?>" name="dm_id">
		  
                  <input type="Name" class="mail_text" value="<?php print $row['dm_name'];?>" name="dm_name">
			      <textarea rows="4" cols="60" wrap="on" name="dm_address"><?php print $row['dm_address'];?></textarea>
                  <input type="Name" class="mail_text" value="<?php print $row['dm_city'];?>" name="dm_city">
                  <input type="number" class="mail_text" value="<?php print $row['dm_pincode'];?>" name="dm_pincode">
			      <input type="text" class="mail_text" value="<?php print $row['dm_deponame'];?>" name="dm_deponame">
			      <input type="text" class="mail_text" value="<?php print $row['dm_contactno'];?>" name="dm_contactno">
                  <input type="email" class="mail_text" value="<?php print $row['dm_email'];?>" name="dm_email">
                  <input type="password" class="mail_text" value="<?php print $row['dm_password'];?>" name="dm_password">
            
               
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
      </div>
      
      <!-- contact section end -->
	  
<?php 
	include("footer.php");
?>