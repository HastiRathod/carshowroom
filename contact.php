<!DOCTYPE HTML>
<html lang="en">
<head>
    <title>Contact Us | NAPP Automobile</title>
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
               <ul class="dc_css3_menu">
                     <li><a href="index.php">Home</a></li>
                     <li><a href="about.html">About</a></li>
                     <li><a href="services.php">Brands</a></li>
                     <li class="active"><a href="contact.php">Contact</a></li>
                     <li><a href="login.php">Login</a></li>
                     <li><a href="register.php">Signup</a></li>
                </ul>
         </nav>	
    </div>	
</header>

<main class="editorial-stream">
    <div class="wrap">
        <section class="statement-canvas">
            <span class="canvas-tag">Inquiries</span>
            <h2>Connect With Our Concierge</h2>
            <p style="color: var(--classic-gray); margin-top: 15px;">Please convey your coordinates and alignment parameters using the ledger below.</p>
            <div class="canvas-divider"></div>
        </section>

        <div class="classic-two-column-split">
            <!-- Form Area -->
            <div class="classic-form-holder">
                <form method="post" action="contact.php" class="classic-form">
                    <div class="classic-input-group">
                        <label>Your Nomenclature / Name</label>
                        <input name="userName" type="text" placeholder="e.g., Arthur Pendragon" required>
                    </div>
                    <div class="classic-input-group">
                        <label>Digital Correspondence / E-Mail</label>
                        <input name="userEmail" type="email" placeholder="name@domain.com" required>
                    </div>
                    <div class="classic-input-group">
                        <label>Subject / Matter of Discussion</label>
                        <textarea name="userMsg" placeholder="Describe the vehicle specifications or requirements..." required></textarea>
                    </div>
                    <div style="text-align: left;">
                        <button type="submit" class="editorial-btn">Transmit Message</button>
                    </div>
                </form>
            </div>

            <!-- Address Area -->
            <div class="classic-info-holder">
                <h3>Our Headquarters</h3>
                <div class="address-lines">
                    <p>National Institute of Technology</p>
                    <p>Srinivasanagar, Surathkal,</p>
                    <p>Mangaluru, India</p>
                </div>
                <div class="contact-lines">
                    <p class="meta-label">Direct Communication</p>
                    <p class="highlighted-value">+91 1234567890</p>
                    <p class="meta-label">Electronic Mail</p>
                    <p class="highlighted-value">nappauto@gmail.com</p>
                </div>
            </div>
        </div>
    </div>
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