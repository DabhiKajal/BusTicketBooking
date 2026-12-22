<?php 
	include("rheader.php");
	include("connect.php")
?>
<!-- contact section start -->
      <div class="contact_section layout_padding">
        <div class="container">
		<form action="feedback_master_code.php" method="post">
          <h1 class="some_text">Feedback<span style="color: #32caeb;"></span></h1>
          <div class="mail_section">            
		    
			<h6>Do you have suggestions on what we can do to provide you with a better service?</h6>
			<textarea  class="massage_box"  placeholder="Type here..." name="feedback_message" required></textarea>
            
			<?php
			
			   $q= "select * from user_master where user_id=$user_id";
			   $res=mysqli_query($cn,$q);
			   while($row=mysqli_fetch_array($res))
			   {
		 ?>
					<input type="hidden" name="user_id" value="<?php print $row['user_id'];?>">
		<?php
			   }
		 ?>
			  
            
             
          </div>
           <div class="send_bt">
				<div class="send_text"> 
               <button type="submit" class="send_text" name="save">Save</button></div>
		  </form>
        </div>
      </div>
     
      <!-- contact section end -->
<?php 
	include("footer.php");
?>