<?php
session_start();
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<title>BMW M4 Specifications | NAPP Automobile</title>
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
				<div class="box_wrapper"><h1>BMW M Series M4 Coupe : (Rs 1.29 Cr*)</h1></div>
				    <div class="single-top"> 	
		  				<div class="lsidebar span_1_of_s">
					   		<div class="editorial-gallery-showcase">
                                <div class="main-featured-photo">
                                    <img src="images/m4-1.jpg" alt="M4 Featured" id="mainExhibitionView" />
                                </div>
                                <div class="editorial-thumbnails-strip">
                                    <div class="thumb-frame active" onclick="document.getElementById('mainExhibitionView').src='images/m4-1.jpg'; resetThumb(this);"><img src="images/m4-1.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/m4-2.jpg'; resetThumb(this);"><img src="images/m4-2.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/m4-3.jpg'; resetThumb(this);"><img src="images/m4-3.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/m4-4.jpg'; resetThumb(this);"><img src="images/m4-4.jpg" alt="" /></div>
                                </div>
                            </div>
						</div>
						<div class="grid span_2_of_3">
							<table class="table">
                                   <thead>
                                       <tr><th>Economy &amp; Performance</th></tr>
                                   </thead>
                                   <tbody>
                                       <tr><td>Mileage: 10.8 kmpl</td></tr>
                                       <tr><td>Engine: 2979 cc</td></tr>
                                       <tr><td>Fuel Type: Petrol</td></tr>
                                       <tr><td>BHP: 429</td></tr>
                                       <tr><td>Service Cost: Rs 63,973/yr</td></tr>
                                       <tr><td>Cylinders: 6</td></tr>
                                       <tr><td>Fuel Tank: 63L</td></tr>
                                       <tr><td>Gears: 7 Speed</td></tr>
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
                                       <tr><td>Seating capacity: 4</td></tr>
                                       <tr><td>Parking Sensor: Yes</td></tr>
                                       <tr><td>Bootspace: 445L</td></tr>
                                       <tr><td>Air Bag: Yes</td></tr>
                                   </tbody>
                            </table>
						</div><div class="clear"></div> 
					</div>
				
                    <table class="table">
                        <thead>
                            <tr><th>M4 highlights</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    BMW has always captured the finest elements to make a car, and successfully unleashed them into entities of grandeur and luxury. This all new model shows the world just why this prominent company dazzles in what they do. The BMW M Series M4 Coupe stands as one of the rarest and most exquisite machines to cruise our streets. The two door vehicle is a blend of both performance and style: It is destined to rule our streets with speed and ferocity, but without compromising on luxury and comfort. This high end sports machine is powered by a M TwinPower turbo engine, which sends it sailing to exhilarating top speeds rarely seen on Indian streets. This high rev engine is built as a six cylinder petrol format. Translating the massive engine capacity to speed is a seven gear dual clutch transmission system, specially designed for the needs of expensive machine. The inner prowess is balanced by the beauty that paints it from the outside: Its low profile is designed for aerodynamics and stealth on the streets. Its fluidic, streamlined shape gives it an imposing look rarely found on regular roads. Its trimmed front grille, stylistically shaped headlights and elegant bumper are all sure to bring it to the fore of all its viewers' eyes.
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