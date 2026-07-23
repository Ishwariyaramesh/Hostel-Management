<?php
// ============================================
// One-time setup: gives every student without a password a default one
// (their password = their roll number). Run once after the migration,
// then delete this file.
// ============================================
require_once 'config.php';

$students = $pdo->query("SELECT id, roll_no FROM students WHERE password IS NULL OR password = ''")->fetchAll();

$count = 0;
foreach ($students as $s) {
    $hash = password_hash($s['roll_no'], PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE students SET password = ? WHERE id = ?")->execute([$hash, $s['id']]);
    $count++;
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Student Setup Complete</title>
<link rel="stylesheet" href="css/style.css"></head>
<body style="padding:40px;font-family:sans-serif;">
    <div class="card" style="max-width:520px;margin:0 auto;">
        <h2>✅ Student logins ready</h2>
        <p><?= $count ?> student(s) were given a default password.</p>
        <p><strong>Each student's default password is their own roll number.</strong>
        They can log in at <code>student/login.php</code> using their roll number as both
        the username and initial password, then change it.</p>
        <p style="color:#d64545;"><strong>Important:</strong> Delete this file (student_setup.php) now for security.</p>
        <a href="student/login.php" class="btn">Go to Student Login</a>
    </div>
</body>
</html>
