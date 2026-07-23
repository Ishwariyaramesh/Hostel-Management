<?php
require_once '../config.php';
require_login();

$complaints = $pdo->query("
    SELECT c.*, s.full_name, s.roll_no
    FROM complaints c JOIN students s ON c.student_id = s.id
    ORDER BY c.id DESC
")->fetchAll();

$base = '../';
$active = 'complaints';
$page_title = 'Complaints';
include '../includes/header.php';
?>

<div class="topbar"><h1>Complaints & Maintenance Requests</h1></div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="actions-bar">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search complaints...">
        </div>
        <a href="add.php" class="btn accent">+ File Complaint</a>
    </div>

    <?php if (count($complaints) === 0): ?>
        <div class="empty-state">No complaints filed yet.</div>
    <?php else: ?>
    <table id="complaintsTable">
        <thead>
            <tr><th>Student</th><th>Subject</th><th>Description</th><th>Status</th><th>Filed On</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($complaints as $c):
                $badge = $c['status'] === 'Resolved' ? 'green' : ($c['status'] === 'In Progress' ? 'orange' : 'red');
            ?>
            <tr>
                <td><?= htmlspecialchars($c['full_name']) ?> (<?= htmlspecialchars($c['roll_no']) ?>)</td>
                <td><?= htmlspecialchars($c['subject']) ?></td>
                <td><?= htmlspecialchars(mb_strimwidth($c['description'], 0, 60, '...')) ?></td>
                <td><span class="badge <?= $badge ?>"><?= $c['status'] ?></span></td>
                <td><?= htmlspecialchars($c['created_at']) ?></td>
                <td>
                    <?php if ($c['status'] !== 'Resolved'): ?>
                        <form method="post" action="update.php" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <?php if ($c['status'] === 'Open'): ?>
                                <button type="submit" name="new_status" value="In Progress" class="btn small secondary">In Progress</button>
                            <?php endif; ?>
                            <button type="submit" name="new_status" value="Resolved" class="btn small">Resolve</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<script>liveSearch('searchInput', 'complaintsTable');</script>

<?php include '../includes/footer.php'; ?>
