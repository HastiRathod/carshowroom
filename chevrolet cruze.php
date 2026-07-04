<?php
session_start();
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<title>Chevrolet Cruze Specifications | NAPP Automobile</title>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,500;1,400&family=Montserrat:wght@200;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link href="css/style.css?v=1.1" rel="stylesheet" type="text/css" media="all" />
</head>
<body>
<div class="header">	
<div class="wrap"> 
	<div class="header-bot">
		 <div class="logo">
			 <a href="index.php"><img src="images/logo1.png" alt="NAPP Auto Logo"></a>
		 </div>
		 <div class="cart">
		    <div class="menu-main">
			   <?php
                 if(isset($_SESSION['s_name'])) {
			         echo '<ul class="dc_css3_menu">' ;
					 echo '<li class="active"><a href="indexlogin.php">Home</a></li>' ;
					 echo '<li><a href="services.php">Brands</a></li>' ;
					 echo '<li><a href="booking.php">Book</a></li>' ;
                     echo '<li><a href="orders.php">Orders</a></li>';
                     echo '<li><a href="logout.php">logout</a></li>' ;
		     	     echo '</ul>' ;
                 } else {
                     echo '<ul class="dc_css3_menu">';
					 echo '<li class="active"><a href="index.php">Home</a></li>';
					 echo '<li><a href="about.html">About</a></li>';
					 echo '<li><a href="services.php">Brands</a></li>';
					 echo '<li><a href="contact.php">Contact</a></li>';
                     echo '<li><a href="login.php">Login</a></li>';
                     echo '<li><a href="register.php">Signup</a></li>';
                     echo '</ul>' ;
                 }
              ?>
			 <div class="clear"></div>
			</div>				
		</div>	
		<div class="clear"></div> 
	   </div>
	  </div>	
</div>
<div class="header-bottom">
	<div class="wrap">
		<div class="single">
				<div class="box_wrapper"><h1>Chevrolet Cruze : (Rs 13.38 - 14.2 Lakh*)</h1></div>
				    <div class="single-top"> 	
		  				<div class="lsidebar span_1_of_s">
					   		<div class="editorial-gallery-showcase">
                                <div class="main-featured-photo">
                                    <img src="images/cr-1.jpg" alt="Cruze Featured" id="mainExhibitionView" />
                                </div>
                                <div class="editorial-thumbnails-strip">
                                    <div class="thumb-frame active" onclick="document.getElementById('mainExhibitionView').src='images/cr-1.jpg'; resetThumb(this);"><img src="images/cr-1.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/cr-2.jpg'; resetThumb(this);"><img src="images/cr-2.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/cr-3.jpg'; resetThumb(this);"><img src="images/cr-3.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/cr-4.jpg'; resetThumb(this);"><img src="images/cr-4.jpg" alt="" /></div>
                                </div>
                            </div>
						</div>
						<div class="grid span_2_of_3">
							<table class="table">
                                   <thead>
                                       <tr>
                                           <th>Economy &amp; Performance</th>
                                       </tr>
                                   </thead>
                                   <tbody>
                                       <tr><td>Mileage: 14.81 kmpl</td></tr>
                                       <tr><td>Engine: 1998 cc</td></tr>
                                       <tr><td>Fuel Type: Diesel</td></tr>
                                       <tr><td>BHP: 163.7</td></tr>
                                       <tr><td>Service Cost: Rs 20,453/yr</td></tr>
                                       <tr><td>Cylinders: 4</td></tr>
                                       <tr><td>Fuel Tank: 60L</td></tr>
                                       <tr><td>Gears: 6 Speed</td></tr>
                                   </tbody>
                            </table>
                            
                            <table class="table">
                                   <thead>
                                       <tr>
                                           <th>Comfort &amp; Safety</th>
                                       </tr>
                                   </thead>
                                   <tbody>
                                       <tr><td>Transmission: Automatic/Manual</td></tr>
                                       <tr><td>ABS: Yes</td></tr>
                                       <tr><td>Rear AC vents: Yes</td></tr>
                                       <tr><td>Driver Airbag: Yes</td></tr>
                                       <tr><td>Seating capacity: 5</td></tr>
                                       <tr><td>Parking Sensor: Yes</td></tr>
                                       <tr><td>Bootspace: 450L</td></tr>
                                       <tr><td>Air Bag: Yes</td></tr>
                                   </tbody>
                            </table>
						</div><div class="clear"></div> 
					</div>
				
                    <table class="table">
                        <thead>
                            <tr>
                                <th>CRUZE highlights</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                   Chevrolet India will discontinue sales of all of its products in India effective December 31, 2017. Its Indian facilities will be utilised for export markets only. Chevrolet has revealed the power and fuel-efficiency figures of the new 1.6-litre Ecotec diesel motor of the upcoming second-generation Cruze. The engine puts out 138PS of max power and 325Nm of peak torque. It returns a certified fuel-efficiency of 22kmpl (highway). This diesel engine comes paired with an option of a new nine-speed automatic (Hydra-Matic 9T50 nine-speed) or a standard six-speed manual. Speaking of the present model, the facelifted Chevrolet Cruze was launched ahead of the 2016 Indian Auto Expo in January at Rs 14.68 lakh (ex-showroom, New Delhi). Soon, after a few weeks, the Cruze's prices were slashed and it now starts at Rs 13.95 lakh (ex-showroom, New Delhi). Speaking of the major additions in the 2016 Chevrolet Cruze, the updated sedan offers new grille, daytime running LEDs, projector fog lamps and seven-inch MyLink infotainment system, among others. Mechanically, the 2016 Cruze remains unchanged with the 2.0-litre VCDi diesel engine that produces 166PS of power along with 380Nm of torque and comes with an option of a six-speed manual or automatic transmission. 
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="container">
                          <div class="row"> 
                            <div class="col-sm-4"></div>
                            <div class="col-sm-4" style="text-align: center; width: 100%;">
                               <?php
                                if(isset($_SESSION['s_name'])) {
                                    echo '<a href="booking.php" class="editorial-btn">Request Allocation Allocation</a>';
                                } else {
                                    echo '<a href="login.php" class="editorial-btn">Authenticate Portfolio to Book Allocation</a>';  
                                }
                                ?>
                            </div>
                            <div class="col-sm-4"></div>
                          </div>
                    </div>	
		</div>
	</div>
</div>
<footer class="classic-footer">
    <div class="wrap footer-container">
        <div class="footer-identity">
            <h3>NAPP AUTOMOBILE</h3>
            <p>Specialists in hyper-luxury vehicle brokerage and rare performance curation.</p>
        </div>
        <div class="footer-contact-details">
            <h4>Coordinates</h4>
            <p class="classic-phone">+91 9876543210</p>
            <p class="classic-email">support@nappauto.com</p>
        </div>
    </div>
    <div class="footer-copyright-bar"><div class="wrap"><p>&copy; <?php echo date('Y'); ?> NAPP AUTO. All Rights Reserved.</p></div></div>
</footer>
<script>
function resetThumb(element) {
    let thumbs = document.querySelectorAll('.thumb-frame');
    thumbs.forEach(t => t.classList.remove('active'));
    element.classList.add('active');
}
</script>
</body>
</html>