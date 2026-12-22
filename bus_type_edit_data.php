<?php 
	include("aheader.php");
?>
<!-- contact section start -->

      <div class="contact_section layout_padding">
        <div class="container">
		
          <h1 class="some_text">Bus Type View<span style="color: #32caeb;"></span></h1>
          <div class="mail_section">
             <form action="bus_type_edit_data_code.php" method="post">
              <?php
		        include("connect.php");
				$bt_id=$_GET['bt_id'];
				
				$q="select * from bus_type_master where bt_id=$bt_id";
				
				
				
				$res=mysqli_query($cn,$q);
				
				if($row=mysqli_fetch_array($res))
				{	
		        ?>  
		          <input type="hidden" value="<?php print $bt_id;?>" name="bt_id">

		          <input type="text" class="mail_text" value="<?php print $row['bt_name'];?>" name="bt_name">
			      <textarea rows="4" cols="60" wrap="on" width="100" name="bt_description"><?php print $row['bt_description'];?></textarea>
             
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
     
 
      <!-- contact section end -->
<?php 
	include("footer.php");
?>