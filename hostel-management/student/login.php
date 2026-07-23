<?php
require_once '../config.php';

if (isset($_SESSION['student_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll_no = trim($_POST['roll_no'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($roll_no === '' || $password === '') {
        $error = 'Please enter both roll number and password.';
    } else {
        // Query active students only
        $stmt = $pdo->prepare("SELECT * FROM students WHERE roll_no = ? AND status = 'Active'");
        $stmt->execute([$roll_no]);
        $student = $stmt->fetch();

        if ($student && password_verify($password, $student['password'])) {
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['student_name'] = $student['full_name'];
            $_SESSION['student_roll_no'] = $student['roll_no'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid roll number or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login - Hostel Lily</title>
<link rel="stylesheet" href="../css/style.css">
<style>
    /* Styling variant for student login */
    .login-wrapper {
        background: linear-gradient(135deg, #1b3d40 0%, #112628 100%) !important;
    }
    .badge-student {
        background: var(--accent);
        color: #fff;
        padding: 2px 8px;
        font-size: 11px;
        font-weight: bold;
        border-radius: 4px;
        vertical-align: middle;
        margin-left: 6px;
        text-transform: uppercase;
    }
</style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-box">
        <h1>🏠 Hostel Lily <span class="badge-student">Student</span></h1>
        <p class="sub">Sign in using your Roll Number</p>

        <?php if ($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <label>Roll Number</label>
            <input type="text" name="roll_no" placeholder="e.g. 2026CS01" required autofocus style="width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid var(--border); border-radius: var(--radius);">

            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid var(--border); border-radius: var(--radius);">

            <button class="btn full" type="submit">Login</button>
        </form>
        <p style="text-align: center; margin-top: 20px; font-size: 13px; color: var(--muted);">
            Are you an admin? <a href="../login.php" style="color: var(--primary); font-weight: bold;">Admin Login</a>
        </p>
    </div>
</div>
</body>
</html>
