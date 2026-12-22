<?php 
	include("vheader.php");
?>

<div class="container-fluid">
<div class="row"> 
      <!-- testimonial section end -->
    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
              <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
              <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
              <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
              <div class="carousel-item active">
                <div class="client_main">
                  <div class=""><img src="images/img4.jpg" width="1600" height="550px"></div>
                 </div>
              </div>
              <div class="carousel-item">
                <div class="client_main">
                    <div class="image_9"><img src="images/img2.jpg" width="1600" height="550px"></div>
                </div>
              </div>
              <div class="carousel-item">
                <div class="client_main">
                    <div class="image_9"><img src="images/img3.jpg" width="1600" height="550px"></div>                  
                </div>
              </div>
            </div>
          </div>
	</div>
      </div>
	  
	  
	  <div class="container-fluid">
 <div class="header-section">
        <h1 style="color:white;">GSRTC</h1>
        <p>Enjoy the rich heritage & Warm Hospitality of Gujarat with GSRTC</p>
        <p><strong>Avail Discount on premium and non premium services</strong></p>
    </div>
	</div>
     <!-- banner section start -->
      <div class="banner_section layout_padding" style="background:url('images/banner-bg.png');">
        <div class="container" >
          
          <div class="banner_section2">
            <form action="book.php" method="post">
              
			<div class="row">
                
			  <div class="col-md-4">
          <div class="form-group">
				  
          <select name="source" class="form-control" >
		  <option value="0">Select Source</option>
		  <?php include("connect.php");
		  $q="select distinct route_from_place from route_master";
		  $res=mysqli_query($cn,$q);
		  while($row=mysqli_fetch_array($res))
		  {
		  ?>
		  <option value="<?php print $row['route_from_place'];?>">
		  <?php print $row['route_from_place'];?></option>
		  <?php
		  }
		  ?>
		  </select>                   
                  </div>
                </form>
              </div>
              <div class="col-md-4">
                
                <div class="form-group">
          <select name="destination" class="form-control">
		  <option value="0">Select Destination</option>
		  <?php include("connect.php");
		  $q="select distinct route_to_place from route_master";
		  $res=mysqli_query($cn,$q);
		  while($row=mysqli_fetch_array($res))
		  {
		  ?>
		  <option value="<?php print $row['route_to_place'];?>">
		  <?php print $row['route_to_place'];?></option>
		  <?php
		  }
		  ?>
		  </select><br>                   
				   </div>
              </div>
			       <div class="col-md-4">
                
                  <div class="form-group" >
                    <select name="bt_id" class="form-control" >
		            <option value="0">Select Bus type </option>
		            <?php include("connect.php");
		            $q="select * from bus_type_master";
		            $res=mysqli_query($cn,$q);
		            while($row=mysqli_fetch_array($res))
		            {
		            ?>
		            <option value="<?php print $row['bt_id'];?>">
		            <?php print $row['bt_name'];?></option>
		            <?php
		            }
		            ?>
		            </select>
					
                     </div>
                     </div>
						
					 <div class="send_bt">
				<div class="send_text">
				
               <button type="submit" class="send_text" >Search</button></div>
               </div>
            </form>
          </div>
          </div>
      <!-- banner section end -->
     </div>
	 </div>
	
      <!-- works section end -->
     
      
<?php 
	include("footer.php");
?>

