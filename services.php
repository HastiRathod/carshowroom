<?php
session_start();
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <title>Brands Gallery | NAPP Automobile</title>
    <link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,500;1,400&family=Montserrat:wght@200;400;500&display=swap" rel="stylesheet">
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.8.3/jquery.min.js"></script>
    <script type="text/javascript" src="js/jquery.lightbox.js"></script>
    <link rel="stylesheet" type="text/css" href="css/lightbox.css" media="screen">
    <script type="text/javascript">
        $(function() {
            $('.portfolio-card-link').lightBox();
        });
    </script>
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
    <!-- Fine Motorcars Section -->
    <section class="wrap catalog-section">
        <div class="statement-canvas">
            <span class="canvas-tag">Curated Collection</span>
            <h2>Fine Motorcars</h2>
            <div class="canvas-divider"></div>
        </div>

        <div class="portfolio-grid">
            <!-- Card 1 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/Chevrolet.jpg"><img src="images/Chevrolet.jpg" alt="Chevrolet"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="chervolet.php">Chevrolet</a></h3>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/bmw.jpg"><img src="images/bmw.jpg" alt="BMW"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="bmw.php">BMW</a></h3>
                </div>
            </div>
            <!-- Card 3 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/audi.jpg"><img src="images/audi.jpg" alt="Audi"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="audi.php">Audi</a></h3>
                </div>
            </div>
            <!-- Card 4 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/Toyota1.png"><img src="images/Toyota1.png" alt="Toyota"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="toyota.php">Toyota</a></h3>
                </div>
            </div>
            <!-- Card 5 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/AstonMartin.png"><img src="images/AstonMartin.png" alt="Aston Martin"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="aston%20martin.php">Aston Martin</a></h3>
                </div>
            </div>
            <!-- Card 6 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/Mitsubishi.jpg"><img src="images/Mitsubishi.jpg" alt="Mitsubishi"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="mitsubishi.php">Mitsubishi</a></h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Fine Superbikes Section -->
    <section class="wrap catalog-section">
        <div class="statement-canvas">
            <span class="canvas-tag">Precision Machines</span>
            <h2>Superbikes</h2>
            <div class="canvas-divider"></div>
        </div>

        <div class="portfolio-grid">
            <!-- Bike 1 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/bmwbike.png"><img src="images/bmwbike.png" alt="BMW Bikes"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="bmwbike.php">BMW Bikes</a></h3>
                </div>
            </div>
            <!-- Bike 2 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/ducati.png"><img src="images/ducati.png" alt="Ducati"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="ducati.php">Ducati</a></h3>
                </div>
            </div>
            <!-- Bike 3 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/kawasaki.png"><img src="images/kawasaki.png" alt="Kawasaki"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="kawasaki.php">Kawasaki</a></h3>
                </div>
            </div>
            <!-- Bike 4 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/download.png"><img src="images/download.png" alt="Yamaha"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="yamaha.php">Yamaha</a></h3>
                </div>
            </div>
            <!-- Bike 5 -->
            <div class="portfolio-item">
                <div class="portfolio-image">
                    <a class="portfolio-card-link" href="images/honda.png"><img src="images/honda.png" alt="Honda"></a>
                </div>
                <div class="portfolio-meta">
                    <h3><a href="honda.php">Honda</a></h3>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="classic-footer">
    <div class="wrap footer-container">
        <div class="footer-identity">
            <h3>NAPP AUTOMOBILE</h3>
            <p>Specialists in hyper-luxury vehicle brokerage and rare performance curation.</p>
        </div>
        <div class="footer-navigation-links">
            <h4>Inquiries</h4>
            <ul>
                <li><a href="about.html">Our Heritage</a></li>
                <li><a href="services.php">The Collection</a></li>
                <li><a href="contact.php">Private Showings</a></li>
            </ul>
        </div>
        <div class="footer-contact-details">
            <h4>Coordinates</h4>
            <p class="classic-phone">+91 9876543210</p>
            <p class="classic-email">support@nappauto.com</p>
        </div>
    </div>
    <div class="footer-copyright-bar"><div class="wrap"><p>&copy; NAPP AUTO. Crafted for Distinction.</p></div></div>
</footer>

</body>
</html>