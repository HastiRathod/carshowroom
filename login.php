<?php
session_start();
$error   = '';
$success = '';

if (isset($_POST["login"])) {
    if (!empty($_POST['useremail']) && !empty($_POST['pass'])) {
        $useremail = trim($_POST['useremail']);
        $pass      = $_POST['pass'];

        $db = new mysqli("localhost", "root", "root", "car_showroom");

        if ($db->connect_error) {
            $error = 'Database connection failed.';
        } else {
            // Prepared statement — no SQL injection
            $stmt = $db->prepare("SELECT name, pass FROM customer WHERE email = ?");
            $stmt->bind_param("s", $useremail);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            // Supports both legacy plaintext passwords (old data) and bcrypt hashes (new data)
            $valid = false;
            if ($row) {
                if (password_verify($pass, $row['pass'])) {
                    $valid = true; // bcrypt match
                } elseif ($pass === $row['pass']) {
                    $valid = true; // legacy plaintext match (for old seed data)
                }
            }

            if ($valid) {
                $_SESSION['s_name'] = $row['name'];
                header("Location: indexlogin.php");
                exit;
            } else {
                $error = "Invalid email or password.";
            }
        }
    } else {
        $error = "All fields are required.";
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Sign In | NAPP Automobile</title>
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
            <a href="index.php"><img src="images/logo1.png" alt="NAPP Automobile Logo" style="height:65px;"></a>
        </div>
        <nav class="classic-nav">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="services.php">Brands</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li class="active"><a href="login.php">Login</a></li>
                <li><a href="register.php">Signup</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="napp-page">
    <div class="napp-card">
        <h2>Sign In</h2>
        <p class="subtitle">Access your NAPP account</p>

        <?php if ($error): ?>
            <div class="napp-alert-err"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="post">
            <div class="napp-form-group">
                <label>Email</label>
                <input type="email" placeholder="you@example.com" name="useremail" required>
            </div>
            <div class="napp-form-group">
                <label>Password</label>
                <input type="password" placeholder="••••••••" name="pass" required>
            </div>
            <button type="submit" class="napp-btn" value="login" name="login">Sign In</button>
        </form>

        <p class="napp-link">Don't have an account? <a href="register.php">Sign up</a></p>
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
    <div class="footer-copyright-bar">
        <div class="wrap"><p>&copy; <?= date('Y') ?> NAPP AUTO. All Rights Reserved.</p></div>
    </div>
</footer>

</body>
</html>
