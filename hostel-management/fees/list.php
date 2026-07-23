<?php
require_once '../config.php';
require_login();

// Auto-mark overdue: pending fees past due_date
$pdo->exec("UPDATE fees SET status='Overdue' WHERE status='Pending' AND due_date < CURDATE()");

$fees = $pdo->query("
    SELECT f.*, s.full_name, s.roll_no
    FROM fees f JOIN students s ON f.student_id = s.id
    ORDER BY f.id DESC
")->fetchAll();

$base = '../';
$active = 'fees';
$page_title = 'Fees';
include '../includes/header.php';
?>

<div class="topbar"><h1>Fee Records</h1></div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="actions-bar">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search fee records...">
        </div>
        <a href="add.php" class="btn accent">+ Add Fee Record</a>
    </div>

    <?php if (count($fees) === 0): ?>
        <div class="empty-state">No fee records yet.</div>
    <?php else: ?>
    <table id="feesTable">
        <thead>
            <tr><th>Student</th><th>Roll No</th><th>Amount</th><th>Month</th><th>Due Date</th><th>Paid Date</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($fees as $f):
                $badge = $f['status'] === 'Paid' ? 'green' : ($f['status'] === 'Overdue' ? 'red' : 'orange');
            ?>
            <tr>
                <td><?= htmlspecialchars($f['full_name']) ?></td>
                <td><?= htmlspecialchars($f['roll_no']) ?></td>
                <td>₹<?= number_format($f['amount'], 2) ?></td>
                <td><?= htmlspecialchars($f['month_for']) ?></td>
                <td><?= htmlspecialchars($f['due_date'] ?: '—') ?></td>
                <td><?= htmlspecialchars($f['paid_date'] ?: '—') ?></td>
                <td><span class="badge <?= $badge ?>"><?= $f['status'] ?></span></td>
                <td>
                    <?php if ($f['status'] !== 'Paid'): ?>
                        <a href="mark_paid.php?id=<?= $f['id'] ?>" class="btn small">Mark Paid</a>
                    <?php endif; ?>
                    <a href="delete.php?id=<?= $f['id'] ?>" class="btn small danger confirm-delete" data-confirm="Delete this fee record?">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<script>liveSearch('searchInput', 'feesTable');</script>

<?php include '../includes/footer.php'; ?>
