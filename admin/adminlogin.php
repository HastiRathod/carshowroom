<?php
session_start();
$error = '';

if (isset($_POST["login"])) {
    if (!empty($_POST['user']) && !empty($_POST['pass'])) {
        $user = trim($_POST['user']);
        $pass = $_POST['pass'];

        $db = new mysqli("localhost", "root", "root", "car_showroom");

        if ($db->connect_error) {
            $error = 'Database connection failed.';
        } else {
            // Prepared statement — no SQL injection
            $stmt = $db->prepare("SELECT admin_name, admin_pass FROM admin WHERE admin_name = ?");
            $stmt->bind_param("s", $user);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            // Supports both legacy plaintext and bcrypt hashed admin passwords
            $valid = false;
            if ($row) {
                if (password_verify($pass, $row['admin_pass'])) {
                    $valid = true;
                } elseif ($pass === $row['admin_pass']) {
                    $valid = true; // legacy plaintext fallback
                }
            }

            if ($valid) {
                $_SESSION['admin_name'] = $row['admin_name'];
                header("Location: admin.php");
                exit;
            } else {
                $error = "Invalid username or password!";
            }
        }
    } else {
        $error = "All fields are required!";
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Admin Login | NAPP Automobile</title>
<link href="../css/style.css" rel="stylesheet" type="text/css" media="all" />
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,500;1,400&family=Montserrat:wght@200;400;500&display=swap" rel="stylesheet">
</head>
<body class="admin-body">

<div class="admin-nav">
    <div class="wrap" style="justify-content:center;">
        <div class="brand">NAPP ADMIN</div>
    </div>
</div>

<div class="napp-page">
    <div class="napp-card">
        <h2>Administrator</h2>
        <p class="subtitle">Restricted access — sign in to continue</p>

        <?php if ($error): ?>
            <div class="napp-alert-err"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="adminlogin.php" method="post">
            <div class="napp-form-group">
                <label>Username</label>
                <input type="text" name="user" required autofocus>
            </div>
            <div class="napp-form-group">
                <label>Password</label>
                <input type="password" name="pass" required>
            </div>
            <button type="submit" class="napp-btn" value="login" name="login">Sign In</button>
        </form>
    </div>
</div>

</body>
</html>
