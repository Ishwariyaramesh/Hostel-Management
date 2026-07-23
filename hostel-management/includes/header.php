<?php
// Expects $base (relative path prefix, e.g. '' or '../') and $active (current page key) and $page_title
$base = $base ?? '';
$active = $active ?? '';
$page_title = $page_title ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($page_title) ?> - Hostel Lily</title>
<link rel="stylesheet" href="<?= $base ?>css/style.css">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">🏠 Hostel <span>Lily</span></div>
        <nav>
            <a href="<?= $base ?>index.php" class="<?= $active === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
            <a href="<?= $base ?>students/list.php" class="<?= $active === 'students' ? 'active' : '' ?>">🎓 Students</a>
            <a href="<?= $base ?>rooms/list.php" class="<?= $active === 'rooms' ? 'active' : '' ?>">🛏️ Rooms</a>
            <a href="<?= $base ?>fees/list.php" class="<?= $active === 'fees' ? 'active' : '' ?>">💰 Fees</a>
            <a href="<?= $base ?>complaints/list.php" class="<?= $active === 'complaints' ? 'active' : '' ?>">🛠️ Complaints</a>
        </nav>
        <a href="<?= $base ?>change_password.php" style="display:block;padding:12px 20px;color:#cfe0dd;font-size:14px;">🔑 Change Password</a>
        <a href="<?= $base ?>logout.php" class="logout">⎋ Logout</a>
    </aside>
    <main class="main">
