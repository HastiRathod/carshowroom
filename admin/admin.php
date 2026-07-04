<?php
$page_title = 'Dashboard';
require 'includes_header.php';

$db = new mysqli("localhost", "root", "root", "car_showroom");
$stats = ['cars' => 0, 'models' => 0, 'orders' => 0, 'customers' => 0];
if (!$db->connect_error) {
    $stats['cars']      = $db->query("SELECT COUNT(*) c FROM car")->fetch_assoc()['c'] ?? 0;
    $stats['models']    = $db->query("SELECT COUNT(*) c FROM model")->fetch_assoc()['c'] ?? 0;
    $stats['orders']    = $db->query("SELECT COUNT(*) c FROM sale2")->fetch_assoc()['c'] ?? 0;
    $stats['customers'] = $db->query("SELECT COUNT(*) c FROM customer")->fetch_assoc()['c'] ?? 0;
}
?>

<h2 style="font-family:'Cormorant Garamond',serif;font-weight:300;font-size:1.8rem;margin-bottom:24px;">
    Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?>
</h2>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon">🚗</div>
        <div class="stat-num"><?= $stats['cars'] ?></div>
        <div class="stat-label">Units in Stock</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-num"><?= $stats['models'] ?></div>
        <div class="stat-label">Vehicle Models</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🧾</div>
        <div class="stat-num"><?= $stats['orders'] ?></div>
        <div class="stat-label">Total Orders</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👤</div>
        <div class="stat-num"><?= $stats['customers'] ?></div>
        <div class="stat-label">Customers</div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">Quick Actions</div>
    <div class="admin-card-body" style="display:flex;gap:14px;flex-wrap:wrap;">
        <a href="adminaddcar.php" class="napp-btn" style="width:auto;padding:12px 24px;">+ Add Vehicle</a>
        <a href="admincars.php" class="napp-btn" style="width:auto;padding:12px 24px;background:#444;">View Inventory</a>
        <a href="adminorders.php" class="napp-btn" style="width:auto;padding:12px 24px;background:#444;">View Orders</a>
    </div>
</div>

<?php require 'includes_footer.php'; ?>
