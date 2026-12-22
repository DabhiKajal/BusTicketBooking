<?php
include("rheader.php");
?>
      
        <?php
			$tt_id=$_POST['tt_id'];
		?>
		
		
		 
<div class="container" style='background-color:white;'>
		 
		<div class="header-section">
        <h1 style="color:white;">GSRTC</h1>
        <p>Enjoy the rich heritage & Warm Hospitality of Gujarat with GSRTC</p>
        <p><strong>Avail Discount on premium and non premium services</strong></p>
        </div>

		 <div class="row" style="margin-top:20px;">
		 <form action="book_code.php" method="post">
		 <div  class="col-md-12">
	    
         <div class="row">
		 <div  class="col-md-4">
	     <img src="images/seats.jpg" class="img_fluid" width="70%" height="100%">
	     </div>		  
		  
		
         <div class="col-md-6">
			<input type="hidden" value="<?php print $tt_id;?>" name="tt_id">
			
			<input type="hidden" value="<?php print $user_id;?>" name="user_id">
			
			<label for="select_adult">Select Adult</label>
			<select name="adult" class="mail_text">                                          
		   <option value="0">0</option>
		   <option value="1">1</option>
		   <option value="2">2</option>
		   <option value="3">3</option>
		   <option value="4">4</option>
		   <option value="5">5</option>
		   <option value="6">6</option>
		   </select><br>
			
			
		    <label for="select_child">Select Child</label>
		   <select name="child" class="mail_text">
		   <option value="0">0</option>
		   <option value="1">1</option>
		   <option value="2">2</option>
		   <option value="3">3</option>
		   <option value="4">4</option>
		   <option value="5">5</option>
		   <option value="6">6</option>
		   </select><br>
	     
			<label for="single_lady">single lady</label>
			<input type="checkbox" value="single_lady" class="" name="single_lady" ><br>
			
			<label for="booking_day">Enter Day of Booking</label><br>
			<input type="date" class="mail_text" name="booking_day" required>	
			
			
		   <div class="book">
			<div class="book_now" style="text-align:right;"> 
			<button type="submit" class="book_now" name="save" style="color:white;">BOOK NOW</button>
			
			</div>
		   </div>
		   
		   </div>
		    </div>
		   </div>
		   </form>
             </div>		   
		  
</div>
<?php
include("footer.php");
?>