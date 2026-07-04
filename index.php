<?php
// ==========================================================================
// NAPP AUTOMOBILE - CLASSIC EDITORIAL HOMEPAGE
// ==========================================================================

$servername = "localhost";
$username   = "root";
$password   = "root";
$dbname     = "car_showroom";

$conn = new mysqli($servername, $username, $password, $dbname);
$brand_count = 4; 
if (!$conn->connect_error) {
    $sql = "SELECT COUNT(*) as total FROM model";
    if ($result = $conn->query($sql)) {
        $row = $result->fetch_assoc();
        $brand_count = $row['total'] > 0 ? $row['total'] : $brand_count;
    }
}
?>
<!DOCTYPE HTML>
<html lang="en">
<head>
    <title>NAPP Automobile | Fine Motorcars & Superbikes</title>
    <link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    
    <!-- Editorial Serif & Sans Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,500;1,400&family=Montserrat:wght@200;400;500&display=swap" rel="stylesheet">
    
    <!-- Subtle Scroll Animations -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<body>

<!-- Minimal Luxury Header Navigation -->
<header class="classic-header">	
    <div class="wrap header-container"> 
         <div class="logo">
             <a href="index.php"><img src="images/logo1.png" alt="NAPP Automobile Logo"></a>
         </div>
         <nav class="classic-nav">
               <ul class="dc_css3_menu">
                     <li class="active"><a href="index.php">Home</a></li>
                     <li><a href="about.html">About</a></li>
                     <li><a href="services.php">Brands</a></li>
                     <li><a href="contact.php">Contact</a></li>
                     <li><a href="login.php">Login</a></li>
                     <li><a href="register.php">Signup</a></li>
                </ul>
         </nav>	
    </div>	
</header>

<!-- Minimalist Hero Exhibition Section -->
<section class="hero-exhibition">
    <div class="wrap hero-wrap" data-aos="fade-in" data-aos-duration="1500">
        <span class="editorial-subtitle">The Connoisseur's Collection</span>
        <h1>Curators of Pure Performance & Fine Engineering</h1>
        <p class="hero-intro">Your dream car is a physical manifestation of aspiration and unyielding determination. At NAPP AUTO, we elevate the acquisition process into a bespoke luxury experience.</p>
        <div class="hero-actions">
            <a href="services.php" class="editorial-btn">View Gallery Portfolio</a>
        </div>
    </div>
</section>

<!-- Main Editorial Content Streams -->
<main class="editorial-stream">
    <div class="wrap">

        <!-- Statement Block: Large Center Typography -->
        <section class="statement-canvas" data-aos="fade-up">
            <span class="canvas-tag">01 / Introduction</span>
            <h2>"A dream car is a testament to the power of pure imagination turned into mechanical reality."</h2>
            <div class="canvas-divider"></div>
        </section>

        <!-- Chapter 1: Welcome Feature Showcase -->
        <section class="editorial-chapter" data-aos="fade-up">
            <div class="chapter-imagery">
                <img src="images/image.png" alt="Exotic Motorcar Profile" onerror="this.src='images/views.jpg'">
            </div>
            <div class="chapter-prose">
                <h3>A Warm Welcome to <br><em>NAPP Automobile</em></h3>
                <p>We invite you to experience a seamless journey designed exclusively around securing your next dream wheels. Every machine curated within our walls represents elite engineering meant to transform routine travel into memorable adventures.</p>
            </div>
        </section>

        <!-- Chapter 2: Customer Service (Asymmetrical Grid Breakout) -->
        <section class="editorial-chapter reverse" data-aos="fade-up">
            <div class="chapter-imagery">
                <img src="https://thumbs.dreamstime.com/b/technical-support-center-customer-service-internet-business-technology-concept-technical-support-center-customer-service-internet-119668737.jpg" alt="Dedicated Client Support Concierge">
            </div>
            <div class="chapter-prose">
                <h3>Our Promise of <br><em>Exemplary Care</em></h3>
                <p>Client relationships go far beyond simple acquisition. We focus intentionally on precise understanding, clear communication mechanics, and bespoke concierge tokens to elevate every point of contact you share with our team specialists.</p>
            </div>
        </section>

        <!-- Chapter 3: Overview About Our Beasts -->
        <section class="editorial-chapter" data-aos="fade-up">
            <div class="chapter-imagery">
                <img src="images/views.jpg" alt="Luxury Automotive Showroom Dynamics">
            </div>
            <div class="chapter-prose">
                <h3>Beauties by Aesthetics, <br><em>Beasts by Performance</em></h3>
                <p>Every vehicle under our stewardship reflects state-of-the-art integrity and customizable design architectures. From hyper-luxury cars and modern sportbikes to timeless classics and antiques, our inventory meets the strict standards of certified handlers.</p>
            </div>
        </section>

        <!-- Chapter 4: Location Mapping Showcase -->
        <section class="editorial-chapter reverse" data-aos="fade-up">
            <div class="chapter-imagery">
                <img src="images/location.jpeg" alt="Exhibition Location Infrastructure">
            </div>
            <div class="chapter-prose">
                <h3>Establishing a <br><em>National Presence</em></h3>
                <p>With signature showrooms strategically positioned across key regional locations, our network provides direct, elite support. Share your exact structural and engineering parameters, and our logistics team will arrange direct delivery coordinates smoothly.</p>
            </div>
        </section>

    </div>
</main>

<!-- Timeless Academic Footer Grid -->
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
            <ul class="classic-socials">
                <li><a href="https://linkedin.com">LinkedIn</a></li>
                <li><a href="https://facebook.com">Facebook</a></li>
                <li><a href="https://twitter.com/">X</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-copyright-bar">
        <div class="wrap">
            <p>&copy; <?php echo date('Y'); ?> NAPP AUTO. All Rights Reserved. Crafted for Distinction.</p>
        </div>
    </div>
</footer>

<!-- Soft Motion Script Architecture Initialization -->
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        offset: 150,
        once: true
    });
</script>
</body>
</html>