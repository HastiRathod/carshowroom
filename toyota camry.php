<?php
session_start();
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<title>Toyota Camry Specifications | NAPP Automobile</title>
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
				<div class="box_wrapper"><h1>Toyota Camry : (Rs 29.75 - 37.22 Lakh*)</h1></div>
				    <div class="single-top"> 	
		  				<div class="lsidebar span_1_of_s">
					   		<div class="editorial-gallery-showcase">
                                <div class="main-featured-photo">
                                    <img src="images/c-1.jpg" alt="Camry Featured" id="mainExhibitionView" />
                                </div>
                                <div class="editorial-thumbnails-strip">
                                    <div class="thumb-frame active" onclick="document.getElementById('mainExhibitionView').src='images/c-1.jpg'; resetThumb(this);"><img src="images/c-1.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/c-2.jpg'; resetThumb(this);"><img src="images/c-2.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/c-3.jpg'; resetThumb(this);"><img src="images/c-3.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/c-4.jpg'; resetThumb(this);"><img src="images/c-4.jpg" alt="" /></div>
                                </div>
                            </div>
						</div>
						<div class="grid span_2_of_3">
							<table class="table">
                                   <thead>
                                       <tr><th>Economy &amp; Performance</th></tr>
                                   </thead>
                                   <tbody>
                                       <tr><td>Mileage: 19.16 kmpl</td></tr>
                                       <tr><td>Engine: 2494 cc</td></tr>
                                       <tr><td>Fuel Type: Petrol</td></tr>
                                       <tr><td>BHP: 157.7</td></tr>
                                       <tr><td>Service Cost: Rs 26,453/yr</td></tr>
                                       <tr><td>Cylinders: 4</td></tr>
                                       <tr><td>Fuel Tank: 65L</td></tr>
                                       <tr><td>Gears: 6 Speed</td></tr>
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
                                       <tr><td>Seating capacity: 5</td></tr>
                                       <tr><td>Parking Sensor: Yes</td></tr>
                                       <tr><td>Bootspace: 436L</td></tr>
                                       <tr><td>Air Bag: Yes</td></tr>
                                   </tbody>
                            </table>
						</div><div class="clear"></div> 
					</div>
				
                    <table class="table">
                        <thead>
                            <tr><th>CAMRY highlights</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    With 28 per cent GST and 15 per cent luxury cess, the prices of the Camry hybrid have shot by a whopping Rs 6 lakh forcing its sales to drop. The September sales were restricted to mere 32 units. To offset it, Toyota has halted Camry's production owing to low demands in the country. Toyota launched the 2017 model year Camry Hybrid in India in February 2017. It gets a host of additional features such as LED fog lamps, 12-speaker JBL music system, updated navigation system, wireless smartphone charger, power recline rear seats and nine SRS airbags, among others. It continues to be powered by a 2.5-litre petrol engine and an electric motor. The car has a total power output of 205PS and features an ARAI-certified fuel economy figure of 19.16kmpl.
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
                                    echo '<a href="booking.php" class="editorial-btn">Request Allocation</a>';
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