<?php
session_start();
if (!isset($_SESSION["s_name"])) {
    header("location: login.php");
    exit;
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>My Account | NAPP Automobile</title>
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,500;1,400&family=Montserrat:wght@200;400;500&display=swap" rel="stylesheet">
</head>
<body>

<header class="classic-header">
    <div class="wrap header-container">
        <div class="logo">
            <a href="indexlogin.php"><img src="images/logo1.png" alt="NAPP Automobile Logo" style="height:65px;"></a>
        </div>
        <nav class="classic-nav">
            <ul>
                <li class="active"><a href="indexlogin.php">Home</a></li>
                <li><a href="services.php">Brands</a></li>
                <li><a href="booking.php">Book</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="hero-exhibition">
    <div class="wrap hero-wrap">
        <span class="editorial-subtitle">Member Dashboard</span>
        <h1>Welcome back, <?= htmlspecialchars($_SESSION['s_name']) ?></h1>
        <p class="hero-intro">Your collection awaits. Browse our curated inventory, book your next acquisition, or review your order history below.</p>
        <div class="hero-actions">
            <a href="services.php" class="editorial-btn">Browse Collection</a>
            <a href="booking.php" class="editorial-btn" style="background:transparent;color:var(--ink);">Book a Vehicle</a>
        </div>
    </div>
</section>

<main class="editorial-stream">
    <div class="wrap" style="padding-top:60px;">
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;">
            <a href="services.php" style="text-decoration:none;display:block;background:#fff;border:1px solid var(--rule);border-radius:10px;padding:30px;text-align:center;transition:box-shadow .3s;">
                <div style="font-size:2rem;margin-bottom:12px;">🏎️</div>
                <h4 style="color:var(--ink);font-size:1rem;margin-bottom:6px;">Browse Brands</h4>
                <p style="color:var(--muted);font-size:13px;">Explore our curated showroom inventory.</p>
            </a>
            <a href="booking.php" style="text-decoration:none;display:block;background:#fff;border:1px solid var(--rule);border-radius:10px;padding:30px;text-align:center;">
                <div style="font-size:2rem;margin-bottom:12px;">📋</div>
                <h4 style="color:var(--ink);font-size:1rem;margin-bottom:6px;">Book a Vehicle</h4>
                <p style="color:var(--muted);font-size:13px;">Reserve your next acquisition today.</p>
            </a>
            <a href="orders.php" style="text-decoration:none;display:block;background:#fff;border:1px solid var(--rule);border-radius:10px;padding:30px;text-align:center;">
                <div style="font-size:2rem;margin-bottom:12px;">🧾</div>
                <h4 style="color:var(--ink);font-size:1rem;margin-bottom:6px;">My Orders</h4>
                <p style="color:var(--muted);font-size:13px;">View your booking history and status.</p>
            </a>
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
                <li><a href="services.php">The Collection</a></li>
                <li><a href="booking.php">Book a Vehicle</a></li>
                <li><a href="orders.php">My Orders</a></li>
            </ul>
        </div>
        <div class="footer-contact-details">
            <h4>Coordinates</h4>
            <p class="classic-phone">+91 9876543210</p>
            <p class="classic-email">support@nappauto.com</p>
        </div>
    </div>
    <div class="footer-copyright-bar">
        <div class="wrap"><p>&copy; <?= date('Y') ?> NAPP AUTO. All Rights Reserved.</p></div>
    </div>
</footer>

</body>
</html>
