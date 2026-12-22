<?php
include("connect.php");
session_start();
if($_SESSION["r_username"]==null)
{
	header("location:login.php");
}
else
{
	$username=$_SESSION['r_username'];
	
	
	
	$q11="select * from user_master where user_email='$username'";
	$res11=mysqli_query($cn,$q11);
	if($row11=mysqli_fetch_array($res11))
	{
		$user_id=$row11['user_id'];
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
      <title>rheader</title>
	  <link rel="stylesheet" href="css/style5.css">
	  <link rel="stylesheet" href="css/style1.css">
	 
	  <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- bootstrap css -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <!-- style css -->
      <link rel="stylesheet" href="css/style.css">
     
    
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
              <div class="logo"><a href="#"><img src="images/logo3.jpg" height="80px" width="190px"></a></div>
              <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="navbar-nav" id="navbarSupportedContent">
                <ul class="navbar-nav">
				  <li class="nav-item">
                    <a class="nav-link" href="user_home.php">Home</a>
                  </li>

				  
				  <li class="nav-item">
                    <a class="nav-link" href="r_about.php">About</a>
                  </li>
				  
				  <li class="nav-item">
                    <a class="nav-link" href="r_photogallery.php">Photogallery</a>
                  </li>
				  
				  <li class="nav-item">
                    <a class="nav-link" href="r_time_table.php">Time-Table</a>
                  </li>
				  
				  <li class="nav-item">
                    <a class="nav-link" href="feedback_master.php">Feedback</a>
                  </li>
				  
				   <li class="nav-item">
                    <a class="nav-link" href="my_booking.php">MyBooking</a>
                  </li>
				  
				  
				  
					 <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">BusPassForm</a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                      <a class="dropdown-item" href="Student-Pass-Form.pdf" Download>Student Pass Form</a>
                      <a class="dropdown-item" href="Passenger-Pass-Application-Form.pdf" Download>Passenger Pass Form</a>
                 
				  
				   <li class="nav-item">
                    <a class="nav-link" href="r_contactus.php">ContactUs</a>
                  </li>
				  
				  
				  
                  <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                  </li>
                </ul>
                
                  
                </form>
              </div>
            </nav>
          </div>
      </div>
      <!-- header section end -->
