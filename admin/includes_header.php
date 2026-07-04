<?php
/**
 * admin/includes_header.php
 * Shared admin nav. Call with $page_title set, then require this.
 */
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION["admin_name"])) {
    header("location: adminlogin.php");
    exit;
}
$page_title = $page_title ?? 'Admin';
?>
<!DOCTYPE HTML>
<html>
<head>
<title><?= htmlspecialchars($page_title) ?> | NAPP Admin</title>
<link href="../css/style.css" rel="stylesheet" type="text/css" media="all" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body class="admin-body">

<div class="admin-nav">
    <div class="wrap">
        <div class="brand">NAPP ADMIN</div>
        <ul>
            <li class="<?= $page_title === 'Dashboard' ? 'active' : '' ?>"><a href="admin.php">Dashboard</a></li>
            <li class="<?= $page_title === 'Inventory' ? 'active' : '' ?>"><a href="admincars.php">Inventory</a></li>
            <li class="<?= $page_title === 'Add Vehicle' ? 'active' : '' ?>"><a href="adminaddcar.php">Add Vehicle</a></li>
            <li class="<?= $page_title === 'Orders' ? 'active' : '' ?>"><a href="adminorders.php">Orders</a></li>
            <li><a href="adminlogout.php">Logout</a></li>
        </ul>
    </div>
</div>

<div class="admin-content">
    <div class="wrap">
