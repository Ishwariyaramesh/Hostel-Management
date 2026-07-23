<?php
require_once 'config.php';
require_login();

$totalStudents = $pdo->query("SELECT COUNT(*) FROM students WHERE status='Active'")->fetchColumn();
$totalRooms = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
$availableRooms = $pdo->query("SELECT COUNT(*) FROM rooms WHERE status='Available'")->fetchColumn();
$pendingFees = $pdo->query("SELECT COUNT(*) FROM fees WHERE status IN ('Pending','Overdue')")->fetchColumn();
$openComplaints = $pdo->query("SELECT COUNT(*) FROM complaints WHERE status != 'Resolved'")->fetchColumn();
$totalCollected = $pdo->query("SELECT COALESCE(SUM(amount),0) FROM fees WHERE status='Paid'")->fetchColumn();

// Recent students
$recentStudents = $pdo->query("SELECT s.*, r.room_number FROM students s LEFT JOIN rooms r ON s.room_id = r.id ORDER BY s.id DESC LIMIT 5")->fetchAll();

// Recent complaints
$recentComplaints = $pdo->query("SELECT c.*, s.full_name FROM complaints c JOIN students s ON c.student_id = s.id ORDER BY c.id DESC LIMIT 5")->fetchAll();

$base = '';
$active = 'dashboard';
$page_title = 'Dashboard';
include 'includes/header.php';
?>

<div class="topbar">
    <h1>Dashboard</h1>
    <div class="welcome">Welcome, <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="num"><?= $totalStudents ?></div>
        <div class="label">Active Students</div>
    </div>
    <div class="stat-card">
        <div class="num"><?= $availableRooms ?> / <?= $totalRooms ?></div>
        <div class="label">Rooms Available</div>
    </div>
    <div class="stat-card">
        <div class="num"><?= $pendingFees ?></div>
        <div class="label">Pending Fee Payments</div>
    </div>
    <div class="stat-card">
        <div class="num"><?= $openComplaints ?></div>
        <div class="label">Open Complaints</div>
    </div>
    <div class="stat-card">
        <div class="num">₹<?= number_format($totalCollected, 2) ?></div>
        <div class="label">Total Fees Collected</div>
    </div>
</div>

<div class="card">
    <h2>Recently Added Students</h2>
    <?php if (count($recentStudents) === 0): ?>
        <div class="empty-state">No students added yet.</div>
    <?php else: ?>
    <table>
        <thead>
            <tr><th>Name</th><th>Roll No</th><th>Room</th><th>Admission Date</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php foreach ($recentStudents as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['full_name']) ?></td>
                <td><?= htmlspecialchars($s['roll_no']) ?></td>
                <td><?= htmlspecialchars($s['room_number'] ?? '—') ?></td>
                <td><?= htmlspecialchars($s['admission_date']) ?></td>
                <td><span class="badge <?= $s['status'] === 'Active' ? 'green' : 'grey' ?>"><?= $s['status'] ?></span></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Recent Complaints</h2>
    <?php if (count($recentComplaints) === 0): ?>
        <div class="empty-state">No complaints filed yet.</div>
    <?php else: ?>
    <table>
        <thead>
            <tr><th>Student</th><th>Subject</th><th>Status</th><th>Filed On</th></tr>
        </thead>
        <tbody>
            <?php foreach ($recentComplaints as $c):
                $badge = $c['status'] === 'Resolved' ? 'green' : ($c['status'] === 'In Progress' ? 'orange' : 'red');
            ?>
            <tr>
                <td><?= htmlspecialchars($c['full_name']) ?></td>
                <td><?= htmlspecialchars($c['subject']) ?></td>
                <td><span class="badge <?= $badge ?>"><?= $c['status'] ?></span></td>
                <td><?= htmlspecialchars($c['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
