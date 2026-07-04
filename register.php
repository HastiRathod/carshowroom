<?php tag: error_reporting(E_ALL); ini_set('display_errors', 1); ?>
<?php
$success = '';
$errors  = [];

if (isset($_POST['reg'])) {
    $username    = trim($_POST['username'] ?? '');
    $useremail   = trim($_POST['useremail'] ?? '');
    $password    = $_POST['pass'] ?? '';
    $userphone   = trim($_POST['userphone'] ?? '');
    $useraddress = trim($_POST['useraddress'] ?? '');

    // Server-side validation
    if (strlen($username) < 2)                         $errors[] = 'Name must be at least 2 characters.';
    if (!filter_var($useremail, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[0-9]{10}$/', $userphone))        $errors[] = 'Enter a valid 10-digit phone number.';
    if (strlen($password) < 6)                          $errors[] = 'Password must be at least 6 characters.';
    if (strlen($useraddress) < 3)                        $errors[] = 'Please enter your address.';

    if (empty($errors)) {
        $db = new mysqli("localhost", "root", "root", "car_showroom");

        if ($db->connect_error) {
            $errors[] = 'Database connection failed.';
        } else {
            // Check duplicate email first
            $check = $db->prepare("SELECT c_id FROM customer WHERE email = ?");
            $check->bind_param("s", $useremail);
            $check->execute();
            if ($check->get_result()->fetch_assoc()) {
                $errors[] = 'An account with this email already exists.';
            }
            $check->close();
        }

        if (empty($errors)) {
            // Hash password before storing — never store plaintext
            $hashed = password_hash($password, PASSWORD_BCRYPT);

            // Using the existing stored procedure but with a hashed password
            $stmt = $db->prepare("CALL register(?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $username, $useremail, $hashed, $userphone, $useraddress);
            if ($stmt->execute()) {
                $success = 'Registration successful! You can now sign in.';
            } else {
                $errors[] = 'Registration failed. Please try again.';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Sign Up | NAPP Automobile</title>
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
                <li><a href="login.php">Login</a></li>
                <li class="active"><a href="register.php">Signup</a></li>
            </ul>
        </nav>
    </div>
</header>

<div class="napp-page">
    <div class="napp-card" style="max-width:560px;">
        <h2>Create Account</h2>
        <p class="subtitle">Join the NAPP collector's circle</p>

        <?php if ($success): ?>
            <div class="napp-alert-ok">
                <?= htmlspecialchars($success) ?>
                <a href="login.php" style="color:#155724;text-decoration:underline;margin-left:6px;">Sign in →</a>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="napp-alert-err">
                <?php foreach ($errors as $e): ?>
                    <div>• <?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="post">
            <div class="napp-form-group">
                <label>Full Name</label>
                <input type="text" placeholder="Your name" name="username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
            </div>
            <div class="napp-form-group">
                <label>Email Address</label>
                <input type="email" placeholder="you@example.com" name="useremail"
                       value="<?= htmlspecialchars($_POST['useremail'] ?? '') ?>" required>
            </div>
            <div class="napp-form-group">
                <label>Address</label>
                <input type="text" placeholder="Your address" name="useraddress"
                       value="<?= htmlspecialchars($_POST['useraddress'] ?? '') ?>" required>
            </div>
            <div class="napp-form-group">
                <label>Phone Number</label>
                <input type="text" placeholder="10-digit mobile number" name="userphone"
                       value="<?= htmlspecialchars($_POST['userphone'] ?? '') ?>" required>
            </div>
            <div class="napp-form-group">
                <label>Password</label>
                <input type="password" placeholder="Minimum 6 characters" name="pass" required>
            </div>
            <button type="submit" name="reg" class="napp-btn" value="reg">Sign Up</button>
        </form>

        <p class="napp-link">Already have an account? <a href="login.php">Sign in</a></p>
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
