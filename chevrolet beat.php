<?php
session_start();
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<title>Vehicle Details</title>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,500;1,400&family=Montserrat:wght@200;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
</head>
<body>

<header class="classic-header">	
    <div class="wrap header-container"> 
         <div class="logo">
             <a href="index.php"><img src="images/logo1.png" alt="NAPP Automobile Logo"></a>
         </div>
         <nav class="classic-nav">
			   <?php
                 if(isset($_SESSION['s_name'])) {
			         echo '<ul class="dc_css3_menu">';
					 echo '<li><a href="indexlogin.php">Home</a></li>';
					 echo '<li><a href="services.php">Brands</a></li>';
					 echo '<li><a href="booking.php">Book</a></li>';
                     echo '<li><a href="orders.php">Orders</a></li>';
                     echo '<li><a href="logout.php">Logout</a></li>';
		     	     echo '</ul>';
                 } else {
                     echo '<ul class="dc_css3_menu">';
					 echo '<li><a href="index.php">Home</a></li>';
					 echo '<li><a href="about.html">About</a></li>';
					 echo '<li><a href="services.php">Brands</a></li>';
					 echo '<li><a href="contact.php">Contact</a></li>';
                     echo '<li><a href="login.php">Login</a></li>';
                     echo '<li><a href="register.php">Signup</a></li>';
                     echo '</ul>';
                 }
              ?>
         </nav>	
    </div>	
</header>

<main class="editorial-stream">
    <div class="wrap">
        
        <section class="statement-canvas">
            <span class="canvas-tag">Vehicle Specifications</span>
            <h2>Chevrolet Beat</h2>
            <p style="color: var(--classic-cream); font-style: italic; font-size: 1.1rem; margin-top: 5px;">Estimated Valuation: Rs 3.92 - 5.88 Lakh*</p>
            <div class="canvas-divider"></div>
        </section>

        <div class="classic-two-column-split">
            <!-- Left Side: Refined Slider Component Layout -->
            <div class="classic-form-holder" style="flex: 1.2;">
                <div id="container">
                    <div id="products_example">
                        <!-- Clean, Standard Editorial Gallery Frame -->
<div class="editorial-gallery-showcase">
    <div class="main-featured-photo">
        <!-- This is your primary featured vehicle photo -->
        <img src="images/b-1.jpg" alt="Featured Vehicle" id="mainExhibitionView" />
    </div>
    
    <div class="editorial-thumbnails-strip">
        <div class="thumb-frame active" onclick="document.getElementById('mainExhibitionView').src='images/b-1.jpg'; resetThumb(this);"><img src="images/b-1.jpg" alt="" /></div>
        <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/b-2.jpg'; resetThumb(this);"><img src="images/b-2.jpg" alt="" /></div>
        <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/b-3.jpg'; resetThumb(this);"><img src="images/b-3.jpg" alt="" /></div>
        <div class="thumb-frame" onclick="document.getElementById('mainExhibitionView').src='images/b-4.jpg'; resetThumb(this);"><img src="images/b-4.jpg" alt="" /></div>
    </div>
</div>

<script>
function resetThumb(element) {
    let thumbs = document.querySelectorAll('.thumb-frame');
    thumbs.forEach(t => t.classList.remove('active'));
    element.classList.add('active');
}
</script>
                    </div>
                </div>
            </div>

            <!-- Right Side: Structural Specifications Cards Grid Layout -->
            <div class="classic-info-holder" style="flex: 1; border-left: 1px solid var(--classic-border); padding-left: 40px;">
                <div class="spec-editorial-grid">
                    <div class="spec-card">
                        <h4>Economy Metric</h4>
                        <p><span>Mileage:</span> 25.40 kmpl</p>
                        <p><span>Fuel Type:</span> Diesel</p>
                        <p><span>Est. Service Cost:</span> Rs 7,453/yr</p>
                        <p><span>Fuel Reservoir Tank:</span> 35L</p>
                    </div>
                    <div class="spec-card">
                        <h4>Performance Vector</h4>
                        <p><span>Engine Displacement:</span> 936 cc</p>
                        <p><span>Brake Horsepower (BHP):</span> 56.74</p>
                        <p><span>Cylinder Count:</span> 4 Cylinders</p>
                        <p><span>Transmission Gears:</span> 5 Speed Manual</p>
                    </div>
                    <div class="spec-card">
                        <h4>Comfort Metrics</h4>
                        <p><span>Transmission Mechanism:</span> Manual</p>
                        <p><span>Rear Cabin AC Vents:</span> No</p>
                        <p><span>Total Seating Capacity:</span> 5 Seats</p>
                        <p><span>Luggage Bootspace Capacity:</span> 170L</p>
                    </div>
                    <div class="spec-card">
                        <h4>Safety Architecture</h4>
                        <p><span>Antilock Braking (ABS):</span> Yes</p>
                        <p><span>Primary Driver Airbag:</span> No</p>
                        <p><span>Rear Parking Sensor Assist:</span> No</p>
                        <p><span>Secondary Air Bag Unit:</span> Yes</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Archival Narrative Summary Block Section -->
        <section class="narrative-highlights-box">
            <h3>Exhibition Overview &amp; Architectural Highlights</h3>
            <p>Chevrolet India will discontinue sales of all of its products in India effective December 31, 2017. Its Indian facilities will be utilised for export markets only. Chevrolet will launch the updated Beat hatchback in India in July 2017. Once launched, it will renew its rivalry with the Ford Figo, Hyundai Grand i10, Tata Tiago and the Maruti Suzuki Ignis. In January this year, we spied the upcoming 2017 Beat, completely undisguised, inside-out. The thoroughly updated hatch will share the platform and a few of its body panels with the current Beat. The dashboard is also borrowed with subtle changes and features a dual-tone layout – black and beige with silver and chrome accents – unlike the current all-black layout. The highlight on the inside is the addition of Chevrolet's latest MyLink infotainment system, which supports both Apple CarPlay and Google Android Auto (probably a seven-inch unit). We expect the automaker to launch the 2017 Beat clan, which include the Beat Essentia (compact sedan), Beat and the Beat Activ (cross hatch) in the first half of 2017. Also, these cars are expected carry over the current set of engines, likely with a slight retune.</p>
            <p>The outgoing Beat is available with two engine options – 1.2-litre petrol (four-cylinder) and 1.0-litre diesel (three-cylinder). The petrol puts out 77.9PS/ 106.5Nm (ARAI certified fuel efficiency of 17.8kmpl) and the diesel churns out 57.1PS and 142.5Nm (ARAI certified fuel efficiency of 25.44kmpl). Both the engines come mated to a five-speed manual transmission.</p>
            
            <div class="action-trigger-container">
               <?php
                if(isset($_SESSION['s_name'])) {
                    echo '<a href="booking.php" class="editorial-btn">Request Machine Allocation Allocation</a>';
                } else {
                    echo '<a href="login.php" class="editorial-btn">Authenticate Portfolio to Book Allocation</a>';  
                }
                ?>
            </div>
        </section>

    </div>
</main>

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

</body>
</html>