<?php
include("connect.php");
session_start();
if($_SESSION["d_username"]==null)
{
	header("location:login.php");
}
else
{
	$username=$_SESSION['d_username'];
	
	
	
	$q11="select * from depo_manager where dm_email='$username'";
	$res11=mysqli_query($cn,$q11);
	if($row11=mysqli_fetch_array($res11))
	{
		$dm_id=$row11['dm_id'];
	}
}
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>dheader</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <!-- style css -->
      <link rel="stylesheet" href="css/style.css">
      <!-- Responsive-->
      <link rel="stylesheet" href="css/responsive.css">
      <!-- fevicon -->
      <link rel="icon" href="images/fevicon.png" type="image/gif" />
      <!-- Scrollbar Custom CSS -->
      <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
      <!-- Tweaks for older IEs-->
     <link rel="stylesheet" href="css/font-awesome.css">
      <!-- owl stylesheets --> 
      <link rel="stylesheet" href="css/owl.carousel.min.css">
      <link rel="stylesheet" href="css/owl.theme.default.min.css">
       <link rel="stylesheet" href="css/jquery.fancybox.min.css" media="screen">
   </head>
   <!-- body -->
   <body>
      <!-- header section start -->
      <div class="header_section">
        <div class="header_main">
          <div class="container-fluid">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
              <div class="logo"><a href="#"><img src="images/logo3.jpg" height="80px" width="210px"></a></div>
              <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
				
				 <li class="nav-item">
                    <a class="nav-link" href="depomanager_page.php">Dashboard</a>
                  </li>
				 
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Route</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                      <a class="dropdown-item" href="d_route_master.php">Add Route</a>
                      <a class="dropdown-item" href="d_view_route_deatil.php">View Route</a>
                       </div>
                  </li>
                  <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Time-Table</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                      <a class="dropdown-item" href="d_time_table_master.php">Add Time Table</a>
                      <a class="dropdown-item" href="d_view_time_table_detail.php">View Time Table</a>
                         </div>
                  </li>
				 
                  <li class="nav-item">
                    <a class="nav-link" href="d_view_booking_detail.php">Booking</a>
                  </li>
				  
				  <li class="nav-item">
                    <a class="nav-link" href="d_view_user_detail.php">user</a>
                  </li>
				  
				  <li class="nav-item">
                    <a class="nav-link" href="d_view_feedback_detail.php">feedback</a>
                  </li>
				  
				  <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                  </li>
				  
                </ul>
               </div>
			   </div>
              </div>
            </nav>
          </div>
      
      <!-- header section end -->
