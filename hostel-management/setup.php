<?php
// ============================================
// One-time setup: creates/resets the default admin account
// Visit this file once in your browser (e.g. http://localhost/hostel-management/setup.php)
// then DELETE it or block access to it for security.
// ============================================
require_once 'config.php';

$username = 'admin';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$existing = $pdo->prepare("SELECT id FROM admins WHERE username = ?");
$existing->execute([$username]);

if ($existing->fetch()) {
    $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE username = ?");
    $stmt->execute([$hash, $username]);
    $action = 'updated';
} else {
    $stmt = $pdo->prepare("INSERT INTO admins (username, password, full_name) VALUES (?, ?, 'Hostel Administrator')");
    $stmt->execute([$username, $hash]);
    $action = 'created';
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Setup Complete</title>
<link rel="stylesheet" href="css/style.css"></head>
<body style="padding:40px;font-family:sans-serif;">
    <div class="card" style="max-width:500px;margin:0 auto;">
        <h2>✅ Admin account <?= $action ?></h2>
        <p>You can now log in with:</p>
        <p><strong>Username:</strong> admin<br><strong>Password:</strong> admin123</p>
        <p style="color:#d64545;"><strong>Important:</strong> Delete this file (setup.php) now, or change the password immediately after logging in, so no one else can reset the admin account.</p>
        <a href="login.php" class="btn">Go to Login</a>
    </div>
</body>
</html>
