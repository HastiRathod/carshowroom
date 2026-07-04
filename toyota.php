<?php
session_start();
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <title>Toyota Portfolio | NAPP Automobile</title>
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
            <h2>Toyota Fleet</h2>
            <div class="canvas-divider"></div>
        </section>

        <section class="portfolio-grid">
            <div class="portfolio-item">
                <div class="portfolio-image"><img src="images/p-1.jpg" alt="Land Cruiser Prado"></div>
                <div class="portfolio-meta">
                    <span class="vehicle-model-label">Land Cruiser Prado</span>
                    <a href="toyota%20prado.php" class="classic-text-link">Explore Details</a>
                </div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-image"><img src="images/fortuner.jpg" alt="Fortuner"></div>
                <div class="portfolio-meta">
                    <span class="vehicle-model-label">Fortuner</span>
                    <a href="toyota%20fortuner.php" class="classic-text-link">Explore Details</a>
                </div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-image"><img src="images/camry.jpg" alt="Camry"></div>
                <div class="portfolio-meta">
                    <span class="vehicle-model-label">Camry</span>
                    <a href="toyota%20camry.php" class="classic-text-link">Explore Details</a>
                </div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-image"><img src="images/e-1.jpg" alt="Etios Cross"></div>
                <div class="portfolio-meta">
                    <span class="vehicle-model-label">Etios Cross</span>
                    <a href="toyota%20etios%20cross.php" class="classic-text-link">Explore Details</a>
                </div>
            </div>
            <div class="portfolio-item">
                <div class="portfolio-image"><img src="images/InnovaCrysta.jpg" alt="Innova Crysta"></div>
                <div class="portfolio-meta">
                    <span class="vehicle-model-label">Innova Crysta</span>
                    <a href="toyota%20innova.php" class="classic-text-link">Explore Details</a>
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