<?php
session_start();
if (!file_exists(__DIR__ . '/config/installed.lock')) { header('Location: install/index.php'); exit; }
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
if (auth()->isLoggedIn()) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (auth()->login($username, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
$clinicName = getSetting('clinic_name', 'ClinicPro HIMS');
$clinicTagline = getSetting('clinic_tagline', 'Healthcare Information Management System');
$clinicLogo = getClinicLogo();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?php echo e($clinicName); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-header">
            <img src="<?php echo $clinicLogo; ?>" alt="Logo" class="clinic-logo">
            <h1><?php echo e($clinicName); ?></h1>
            <p><?php echo e($clinicTagline); ?></p>
        </div>
        <div class="login-body">
            <?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
            <form method="POST" autocomplete="off">
                <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" required autofocus placeholder="Enter your username"></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required placeholder="Enter your password"></div>
                <button type="submit" class="btn btn-primary btn-lg">Sign In</button>
            </form>
            <p style="text-align:center;margin-top:20px;color:#6B7280;font-size:12px">ClinicPro HIMS v1.1 — Secure Healthcare Management</p>
        </div>
    </div>
</body>
</html>
