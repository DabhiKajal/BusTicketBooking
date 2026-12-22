<?php
include("vheader.php");
?>

    
	
    <div class="continer" Style="background-color:white;">
        <div class="header-section">
        <h1 style="color:white;">GSRTC</h1>
        <p>Enjoy the rich heritage & Warm Hospitality of Gujarat with GSRTC</p>
        <p><strong>Avail Discount on premium and non premium services</strong></p>
        </div>

            
			<table class="table table-striped" border="5" style="border:4px solid #002f6c;">
			<?php
			include("connect.php");
			$source=$_POST['source'];
			$destination=$_POST['destination'];
			$bt_id=$_POST['bt_id'];
			
			$data=$source.'-'.$destination;
			
			$q="select * from time_table_master t,route_master r where r.route_id=(select route_id from route_master where route_name='$data')and t.bt_id=$bt_id and t.route_id=r.route_id";
	
			$res=mysqli_query($cn,$q);
			
			while($row=mysqli_fetch_array($res))
			{
			?>
			
                <tr>
                    <td style="background:#003f7j;">
					<div class="row" style="margin-bottom:10px;background:#002f6d;color:#fff;">
						<div class="col-md-4" style="text-align:left;">
						<?php
						$bt_id=$row['bt_id'];
						$q2="select * from bus_type_master where bt_id=$bt_id";
						$res2=mysqli_query($cn,$q2);
						if($row2=mysqli_fetch_array($res2))
						{
							print "<b>".$row2['bt_name']."</b>";
						}							
						?>
						</div>
						<div class="col-md-4" style="text-align:center;">	
							<b><?php print $row['route_name'];?></b>
						</div>
						<div class="col-md-4">
						</div>
					</div>
					
					<div class="row" style="margin-bottom:10px;">
						<div class="col-md-3" style="text-align:left">	
						<b>Arrival Time :</b><?php print $row['arrival_time'];?>
						</div>
						<div class="col-md-3" style="text-align:center">	
						<b>Departure Time :</b><?php print $row['departure_time'];?>
						</div>
						<div class="col-md-3" style="text-align:center">	
						<b>Total Hours :</b><?php print $row['total_hours'];?>
						</div>
						<div class="col-md-3" style="text-align:center">	
						<b>Fair charge :</b><?php print $row['fair_charge']."/Rs";?>
						</div>
					</div>
					
					<div class="row" style="margin-bottom:10px;">
						<div class="col-md-12" style="text-align:center;">
						<?php print "<b>Route :</b>".$row['route_description'];?>
						</div>
					</div>
					<div class="row" style="margin-bottom:10px;">
						<div class="col-md-12">
						<div class="book">
						<div class="book_now" style="text-align:right;">
						<form action="book_now.php" method="post">
						<input type="hidden" name="tt_id" value="<?php print $row['tt_id'];?>">
						<button type="submit" class="book_now" name="save">Book Now</button>
						</form>
						</div>
						</div>
						</div>
						
					</td>
					
                </tr>
				
			<?php
			}
			?>
           
				
            </table>
        </div>
    </div>
<?php
include("footer.php");
?>