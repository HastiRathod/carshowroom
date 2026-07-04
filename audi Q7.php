<?php
session_start();
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<title>Audi Q7 Specifications | NAPP Automobile</title>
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
				<div class="box_wrapper"><h1>Audi Q7 : (Rs 71.08 - 82.07 Lakh*)</h1></div>
				    <div class="single-top"> 	
		  				<div class="lsidebar span_1_of_s">
					   		<div class="editorial-gallery-showcase">
                                <div class="main-featured-photo">
                                    <img src="images/q7_1.jpg" alt="Q7 Featured" id="mainExhibitionView" />
                                </div>
                                <div class="editorial-thumbnails-strip">
                                    <div class="thumb-frame active" onclick="document.getElementById('mainExhibitionView').src='images/q7_1.jpg'; resetThumb(this);"><img src="images/q7_1.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/q7_2.jpg'; resetThumb(this);"><img src="images/q7_2.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/q7-3.jpg'; resetThumb(this);"><img src="images/q7-3.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/q7-4.jpg'; resetThumb(this);"><img src="images/q7-4.jpg" alt="" /></div>
                                </div>
                            </div>
						</div>
						<div class="grid span_2_of_3">
							<table class="table">
                                   <thead>
                                       <tr><th>Economy &amp; Performance</th></tr>
                                   </thead>
                                   <tbody>
                                       <tr><td>Mileage: 14.75 kmpl</td></tr>
                                       <tr><td>Engine: 2967 cc</td></tr>
                                       <tr><td>Fuel Type: Diesel</td></tr>
                                       <tr><td>BHP: 245.41</td></tr>
                                       <tr><td>Service Cost: Rs 20,975/yr</td></tr>
                                       <tr><td>Cylinders: 6</td></tr>
                                       <tr><td>Fuel Tank: 75L</td></tr>
                                       <tr><td>Gears: 8 Speed</td></tr>
                                   </tbody>
                            </table>
                            
                            <table class="table">
                                   <thead>
                                       <tr><th>Comfort &amp; Safety</th></tr>
                                   </thead>
                                   <tbody>
                                       <tr><td>Transmission: Automatic</td></tr>
                                       <tr><td>ABS: Yes</td></tr>
                                       <tr><td>Rear AC vents: Yes</td></tr>
                                       <tr><td>Driver Airbag: Yes</td></tr>
                                       <tr><td>Seating capacity: 7</td></tr>
                                       <tr><td>Parking Sensor: Yes</td></tr>
                                       <tr><td>Bootspace: 295L</td></tr>
                                       <tr><td>Air Bag: Yes</td></tr>
                                   </tbody>
                            </table>
						</div><div class="clear"></div> 
					</div>
				
                    <table class="table">
                        <thead>
                            <tr><th>Q7 highlights</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    Audi India has launched the petrol-powered Q7 40 TFSI in the country. The company has launched it in two trim levels - Premium Plus and Technology. While the former is priced at Rs 67.76 lakh, the latter will cost you Rs 74.43 lakh (both prices, ex-showroom). Both variants are powered by the same 2.0-litre, turbocharged petrol engine. It is tuned to produce 252PS of maximum power and 370Nm of peak torque. It comes mated to an 8-speed Tiptronic automatic transmission that sends power to all four wheels via Audi's quattro drive system. The petrol-powered Q7 accelerates from 0-100kmph in 6.8 seconds, which is 0.3 seconds faster than its diesel-powered sibling, the 45 TDI. The certified mileage for the petrol Q7 is clocked at 11.68kmpl. As far as features are concerned, they are identical to the ones found on the diesel-fed variants - the 45 TDI Quattro Premium Plus and the 45 TDI Quattro Technology. The list includes a 360-degree surround-view camera, dynamic LED headlamps, electronically controlled air suspension with variable damping and a panoramic sunroof. While the Q7 Premium Plus trim makes do with 18-inch alloy wheels and Audi's own music system, the Technology trim gets 19-inch alloys, Matrix LED headlamps, a Bose 3D sound system and a MMI navigation Plus kit which includes an 8.3-inch touchscreen display with on-board GPS navigation system. The list of rivals for the seven-seater Audi Q7 40 TFSI includes the BMW X5 xDrive35i, Jeep Grand Cherokee and the Mercedes-Benz GLE 400 4MATIC.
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
                                    echo '<a href="booking.php" class="editorial-btn">Request Machine Allocation</a>';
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