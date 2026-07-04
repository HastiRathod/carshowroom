<?php
session_start();
if (!isset($_SESSION["s_name"])) {
    header("location: login.php");
    exit;
}

$db = new mysqli("localhost", "root", "root", "car_showroom");
$success = '';
$error   = '';

if (isset($_POST['book'])) {
    $cmodel = trim($_POST['model'] ?? '');
    $user   = $_SESSION["s_name"];

    if (!$cmodel) {
        $error = "Please select a vehicle.";
    } else {
        // Get model number — prepared statement
        $stmt = $db->prepare("SELECT model FROM model WHERE name = ?");
        $stmt->bind_param("s", $cmodel);
        $stmt->execute();
        $modelRow = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$modelRow) {
            $error = "Vehicle model not found.";
        } else {
            $dbmodelno = $modelRow['model'];

            // Transaction + row lock prevents two users booking the last unit simultaneously
            $db->begin_transaction();
            try {
                // FIXED: table is "car" (with chassis_number column), not "vehicle"
                $lock = $db->prepare("SELECT chassis_number FROM car WHERE model = ? LIMIT 1 FOR UPDATE");
                $lock->bind_param("s", $dbmodelno);
                $lock->execute();
                $unit = $lock->get_result()->fetch_assoc();
                $lock->close();

                if (!$unit) {
                    $db->rollback();
                    $error = "Oops! The vehicle you're searching for is currently not available.";
                } else {
                    // Get the user's customer ID
                    $userStmt = $db->prepare("SELECT c_id FROM customer WHERE name = ?");
                    $userStmt->bind_param("s", $user);
                    $userStmt->execute();
                    $userRow = $userStmt->get_result()->fetch_assoc();
                    $userStmt->close();

                    if (!$userRow) {
                        $db->rollback();
                        $error = "Could not find your customer record.";
                    } else {
                        $dbuserid = $userRow['c_id'];

                        // Delete this specific unit by its chassis number (precise, no ambiguity)
                        $del = $db->prepare("DELETE FROM car WHERE chassis_number = ?");
                        $del->bind_param("s", $unit['chassis_number']);
                        $del->execute();
                        $del->close();

                        $ins = $db->prepare("INSERT INTO sale2 (customer_id, carmodel) VALUES (?, ?)");
                        $ins->bind_param("is", $dbuserid, $dbmodelno);
                        $ins->execute();
                        $ins->close();

                        $db->commit();
                        $success = "Booking successful! Check your orders for details.";
                    }
                }
            } catch (Exception $e) {
                $db->rollback();
                // TEMP: shows the real error while debugging — remove this line once confirmed working
                $error = "Booking failed: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Book a Vehicle | NAPP Automobile</title>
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
                <li class="active"><a href="booking.php">Book</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="napp-page">
    <div class="napp-card" style="max-width:560px;">
        <h2>Book Your Vehicle</h2>
        <p class="subtitle">Welcome, <?= htmlspecialchars($_SESSION['s_name']) ?></p>

        <?php if ($success): ?>
            <div class="napp-alert-ok">
                <?= htmlspecialchars($success) ?>
                <a href="orders.php" style="color:#155724;text-decoration:underline;margin-left:6px;">View Orders →</a>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="napp-alert-err"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="booking.php" method="post">
            <div class="napp-form-group">
                <label>Select Your Bike / Car Model</label>
                <select name="model" required>
                    <option value="">— Select vehicle —</option>
                    <optgroup label="Toyota">
                        <option value="Land Cruiser Prado">Toyota Land Cruiser Prado</option>
                        <option value="Fortuner">Toyota Fortuner</option>
                        <option value="Camry">Toyota Camry</option>
                        <option value="Innova Crysta">Toyota Innova Crysta</option>
                        <option value="Etios Cross">Toyota Etios Cross</option>
                    </optgroup>
                    <optgroup label="Audi">
                        <option value="R8">Audi R8</option>
                        <option value="Q7">Audi Q7</option>
                        <option value="RS7">Audi RS7</option>
                        <option value="A8">Audi A8</option>
                        <option value="TT">Audi TT</option>
                    </optgroup>
                    <optgroup label="BMW">
                        <option value="M4">BMW M4</option>
                        <option value="X6">BMW X6</option>
                        <option value="i8">BMW i8</option>
                        <option value="M3">BMW M3</option>
                        <option value="X3">BMW X3</option>
                    </optgroup>
                    <optgroup label="Chevrolet">
                        <option value="Trailblazer">Chevrolet Trailblazer</option>
                        <option value="Cruze">Chevrolet Cruze</option>
                        <option value="Sail">Chevrolet Sail</option>
                        <option value="Beat">Chevrolet Beat</option>
                    </optgroup>
                    <optgroup label="Aston Martin">
                        <option value="Db11">Aston Martin Db11</option>
                        <option value="Rapide">Aston Martin Rapide</option>
                        <option value="Vanquish">Aston Martin Vanquish</option>
                        <option value="Vantage">Aston Martin Vantage</option>
                        <option value="vulcan">Aston Martin Vulcan</option>
                    </optgroup>
                    <optgroup label="Mitsubishi">
                        <option value="Cedia">Mitsubishi Cedia</option>
                        <option value="Lancer">Mitsubishi Lancer</option>
                        <option value="Montero">Mitsubishi Montero</option>
                        <option value="Outlander">Mitsubishi Outlander</option>
                        <option value="Pajero">Mitsubishi Pajero</option>
                    </optgroup>
                    <optgroup label="Superbikes">
                        <option value="S1000RR">BMW S1000RR</option>
                        <option value="GSA1250">BMW GS1250 Adventure</option>
                        <option value="S1000R">BMW S1000R</option>
                        <option value="Panigale">Ducati Panigale V4</option>
                        <option value="Multistrada">Ducati Multistrada 1260</option>
                        <option value="Superleggera">Ducati Superleggera V4</option>
                        <option value="H2R">Kawasaki H2R</option>
                        <option value="Versys">Kawasaki Versys 1000</option>
                        <option value="ZX10R">Kawasaki Ninja ZX10R</option>
                        <option value="R1">Yamaha R1</option>
                        <option value="CBR-1000RR">Honda CBR1000RR</option>
                        <option value="Goldwing">Honda Goldwing</option>
                        <option value="Africa twin">Honda Africa Twin</option>
                    </optgroup>
                </select>
            </div>

            <div style="background:#fafafa;border:1px solid #eee;border-radius:6px;padding:12px 16px;font-size:12px;color:#777;margin-bottom:20px;">
                ℹ️ Booking confirms your purchase intent. Our team will contact you within 24 hours.
            </div>

            <button type="submit" name="book" value="book" class="napp-btn">Confirm Booking</button>
        </form>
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
