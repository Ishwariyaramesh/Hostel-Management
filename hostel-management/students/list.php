<?php
require_once '../config.php';
require_login();

$students = $pdo->query("SELECT s.*, r.room_number FROM students s LEFT JOIN rooms r ON s.room_id = r.id ORDER BY s.id DESC")->fetchAll();

$base = '../';
$active = 'students';
$page_title = 'Students';
include '../includes/header.php';
?>

<div class="topbar">
    <h1>Students</h1>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="actions-bar">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search students...">
        </div>
        <a href="add.php" class="btn accent">+ Add Student</a>
    </div>

    <?php if (count($students) === 0): ?>
        <div class="empty-state">No students found. Click "Add Student" to register one.</div>
    <?php else: ?>
    <table id="studentsTable">
        <thead>
            <tr>
                <th>Name</th><th>Roll No</th><th>Email</th><th>Phone</th>
                <th>Room</th><th>Admission Date</th><th>Status</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $s): ?>
            <tr>
                <td><?= htmlspecialchars($s['full_name']) ?></td>
                <td><?= htmlspecialchars($s['roll_no']) ?></td>
                <td><?= htmlspecialchars($s['email'] ?: '—') ?></td>
                <td><?= htmlspecialchars($s['phone'] ?: '—') ?></td>
                <td><?= htmlspecialchars($s['room_number'] ?? 'Unassigned') ?></td>
                <td><?= htmlspecialchars($s['admission_date']) ?></td>
                <td><span class="badge <?= $s['status'] === 'Active' ? 'green' : 'grey' ?>"><?= $s['status'] ?></span></td>
                <td>
                    <a href="edit.php?id=<?= $s['id'] ?>" class="btn small secondary">Edit</a>
                    <a href="delete.php?id=<?= $s['id'] ?>" class="btn small danger confirm-delete" data-confirm="Delete this student? This also removes their fee & complaint records.">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<script>liveSearch('searchInput', 'studentsTable');</script>

<?php include '../includes/footer.php'; ?>
