<?php
session_start();
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
<title>Toyota Etios Cross Specifications | NAPP Automobile</title>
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
				<div class="box_wrapper"><h1>Toyota Etios Cross : (Rs 6.36 - 8.5 Lakh*)</h1></div>
				    <div class="single-top"> 	
		  				<div class="lsidebar span_1_of_s">
					   		<div class="editorial-gallery-showcase">
                                <div class="main-featured-photo">
                                    <img src="images/e-1.jpg" alt="Etios Featured" id="mainExhibitionView" />
                                </div>
                                <div class="editorial-thumbnails-strip">
                                    <div class="thumb-frame active" onclick="document.getElementById('mainExhibitionView').src='images/e-1.jpg'; resetThumb(this);"><img src="images/e-1.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/e-2.jpg'; resetThumb(this);"><img src="images/e-2.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/e-3.jpg'; resetThumb(this);"><img src="images/e-3.jpg" alt="" /></div>
                                    <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/e-4.jpg'; resetThumb(this);"><img src="images/e-4.jpg" alt="" /></div>
                                </div>
                            </div>
						</div>
						<div class="grid span_2_of_3">
							<table class="table">
                                   <thead>
                                       <tr><th>Economy &amp; Performance</th></tr>
                                   </thead>
                                   <tbody>
                                       <tr><td>Mileage: 23.59 kmpl</td></tr>
                                       <tr><td>Engine: 1364 cc</td></tr>
                                       <tr><td>Fuel Type: Diesel</td></tr>
                                       <tr><td>BHP: 67.05</td></tr>
                                       <tr><td>Service Cost: Rs 3,875/yr</td></tr>
                                       <tr><td>Cylinders: 4</td></tr>
                                       <tr><td>Fuel Tank: 45L</td></tr>
                                       <tr><td>Gears: 5 Speed</td></tr>
                                   </tbody>
                            </table>
                            
                            <table class="table">
                                   <thead>
                                       <tr><th>Comfort &amp; Safety</th></tr>
                                   </thead>
                                   <tbody>
                                       <tr><td>Transmission: Manual/Automatic</td></tr>
                                       <tr><td>ABS: Yes</td></tr>
                                       <tr><td>Rear AC vents: Yes</td></tr>
                                       <tr><td>Driver Airbag: Yes</td></tr>
                                       <tr><td>Seating capacity: 5</td></tr>
                                       <tr><td>Parking Sensor: Yes</td></tr>
                                       <tr><td>Bootspace: 251L</td></tr>
                                       <tr><td>Air Bag: Yes</td></tr>
                                   </tbody>
                            </table>
						</div><div class="clear"></div> 
					</div>
				
                    <table class="table">
                        <thead>
                            <tr><th>ETIOS CROSS highlights</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    Toyota has introduced a limited-run 'X-Edition' of the Etios Cross for the 2017 festive season. It is available in both diesel (1.5-litre) and petrol (1.2-litre only) engine options. The Etios Cross X-Edtion retails at roughly Rs 28,000 more than its respective regular petrol (G) and diesel (VD) variants. Toyota the Toyota Etios Cross is priced in the range of Rs 6.36-7.87 lakh (ex-showroom New Delhi). It is available in two trim levels – G and V – and comes in four variants – V and G (petrol models) and GD and VD (diesel models). The highlight of the Etios Cross include standard dual-front airbags, ABS with EBD and front seat belts with pretensioners and force limiters. It comes with three engine options: two petrol and one diesel motor. All engines come mated to a 5-speed manual transmission. The Etios Cross delivers a claimed mileage of 18.16kmpl (1.2-litre petrol), 16.78kmpl (1.5-litre petrol) and 23.59kmpl (1.5-litre diesel). The Etios Cross competes with other cross-hatches such as the Hyundai i20 Active, VW Cross Polo, Honda WR-V, and the Fiat Avventura.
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