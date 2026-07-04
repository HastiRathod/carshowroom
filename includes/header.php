<?php
/**
 * includes/header.php
 * Call with: $page_title = 'Page Name'; require 'includes/header.php';
 */
$page_title = $page_title ?? 'NAPP Automobile';
$is_admin   = !empty($_SESSION['admin_id']);
$is_user    = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | NAPP Automobile</title>
    <!-- Bootstrap 5 (replaces Bootstrap 3) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<?php
// Works from any subfolder depth
$base = str_repeat('../', substr_count($_SERVER['PHP_SELF'], '/') - 2);
?>
<link href="<?= $base ?>css/style.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet"> 

<link href="/carshowroom/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="/index.php">
            <i class="bi bi-car-front-fill me-2"></i>NAPP Automobile
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navmenu">
            <ul class="navbar-nav ms-auto gap-1">
                <?php if ($is_admin): ?>
                    <li class="nav-item"><a class="nav-link" href="/admin/admin.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/admin/admincars.php">Vehicles</a></li>
                    <li class="nav-item"><a class="nav-link" href="/admin/adminaddcar.php">Add Vehicle</a></li>
                    <li class="nav-item"><a class="nav-link" href="/admin/adminorders.php">Orders</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="/admin/adminlogout.php">Logout</a></li>
                <?php elseif ($is_user): ?>
                    <li class="nav-item"><a class="nav-link" href="/indexlogin.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/vehicle.php">Browse</a></li>
                    <li class="nav-item"><a class="nav-link" href="/booking.php">Book</a></li>
                    <li class="nav-item"><a class="nav-link" href="/orders.php">My Orders</a></li>
                    <li class="nav-item">
                        <span class="nav-link text-warning">
                            <i class="bi bi-person-circle me-1"></i><?= e($_SESSION['user_name']) ?>
                        </span>
                    </li>
                    <li class="nav-item"><a class="nav-link text-danger" href="/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/vehicle.php">Browse</a></li>
                    <li class="nav-item"><a class="nav-link" href="/login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link btn btn-warning text-dark px-3 ms-2" href="/register.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php show_flash(); ?>
