<?php
session_start();
if (!isset($_SESSION["s_name"])) {
    header("location: login.php");
    exit;
}

$db = new mysqli("localhost", "root", "root", "car_showroom");
$cname = $_SESSION["s_name"];
$orders = [];

if (!$db->connect_error) {
    // Single JOIN query replaces the original's nested loop queries
    $stmt = $db->prepare(
        "SELECT s.sale_id, s.customer_id, s.ordertime, m.name AS vehicle_name
         FROM sale2 s
         JOIN customer c ON c.c_id = s.customer_id
         LEFT JOIN model m ON m.model = s.carmodel
         WHERE c.name = ?
         ORDER BY s.ordertime DESC"
    );
    $stmt->bind_param("s", $cname);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>My Orders | NAPP Automobile</title>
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
                <li><a href="indexlogin.php">Home</a></li>
                <li><a href="services.php">Brands</a></li>
                <li><a href="booking.php">Book</a></li>
                <li class="active"><a href="orders.php">Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="napp-page">
    <div class="wrap" style="max-width:900px;">
        <h2 style="font-family:'Cormorant Garamond',serif;font-weight:300;font-size:1.8rem;margin-bottom:6px;text-align:center;">
            Your Order History
        </h2>
        <p style="text-align:center;color:#888;font-size:13px;margin-bottom:30px;">
            Welcome back, <?= htmlspecialchars($cname) ?>
        </p>

        <?php if (empty($orders)): ?>
            <div style="text-align:center;padding:60px 0;color:#999;">
                <p style="font-size:14px;margin-bottom:18px;">You have no orders yet.</p>
                <a href="booking.php" class="napp-btn" style="display:inline-block;width:auto;padding:12px 28px;">Browse Vehicles</a>
            </div>
        <?php else: ?>
            <div style="background:#fff;border-radius:10px;box-shadow:0 1px 8px rgba(0,0,0,.06);overflow:hidden;">
                <table class="napp-table">
                    <thead>
                        <tr>
                            <th>Sale ID</th>
                            <th>Customer ID</th>
                            <th>Vehicle Model</th>
                            <th>Date &amp; Time of Booking</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($o['sale_id']) ?></td>
                                <td><?= htmlspecialchars($o['customer_id']) ?></td>
                                <td><?= htmlspecialchars($o['vehicle_name'] ?? '—') ?></td>
                                <td><?= htmlspecialchars(date('d M Y, h:i A', strtotime($o['ordertime']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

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
