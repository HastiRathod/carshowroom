<?php
session_start();
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <title>Aston Martin Portfolio | NAPP Automobile</title>
    <link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,500;1,400&family=Montserrat:wght@200;400;500&display=swap" rel="stylesheet">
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
					 echo '<li class="active"><a href="services.php">Brands</a></li>';
					 echo '<li><a href="booking.php">Book</a></li>';
                     echo '<li><a href="orders.php">Orders</a></li>';
                     echo '<li><a href="logout.php">Logout</a></li>';
		     	     echo '</ul>';
                 } else {
                     echo '<ul class="dc_css3_menu">';
					 echo '<li><a href="index.php">Home</a></li>';
					 echo '<li><a href="about.html">About</a></li>';
					 echo '<li class="active"><a href="services.php">Brands</a></li>';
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
            <span class="canvas-tag">Showroom Portfolio</span>
            <h2>Aston Martin Heritage</h2>
            <div class="canvas-divider"></div>
        </section>

        <section class="portfolio-grid">
            <div class="portfolio-item">
                <div class="portfolio-image"><img src="images/db-1.jpeg" alt="DB11"></div>
                <div class="portfolio-meta">
                    <span class="vehicle-model-label">DB11</span>
                    <a href="am%20db11.php" class="classic-text-link">Explore Details</a>
                </div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-image"><img src="images/r-1.jpg" alt="Rapide"></div>
                <div class="portfolio-meta">
                    <span class="vehicle-model-label">RAPIDE</span>
                    <a href="am%20rapide.php" class="classic-text-link">Explore Details</a>
                </div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-image"><img src="images/v-1.jpg" alt="Vanquish"></div>
                <div class="portfolio-meta">
                    <span class="vehicle-model-label">VANQUISH</span>
                    <a href="am%20vanquish.php" class="classic-text-link">Explore Details</a>
                </div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-image"><img src="images/va-1.jpg" alt="Vantage"></div>
                <div class="portfolio-meta">
                    <span class="vehicle-model-label">VANTAGE</span>
                    <a href="am%20vantage.php" class="classic-text-link">Explore Details</a>
                </div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-image"><img src="images/vu-1.jpg" alt="Vulcan"></div>
                <div class="portfolio-meta">
                    <span class="vehicle-model-label">VULCAN</span>
                    <a href="am%20vulcan.php" class="classic-text-link">Explore Details</a>
                </div>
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