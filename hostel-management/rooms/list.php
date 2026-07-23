<?php
require_once '../config.php';
require_login();

$rooms = $pdo->query("
    SELECT r.*, (SELECT COUNT(*) FROM students s WHERE s.room_id = r.id AND s.status='Active') AS occupied
    FROM rooms r ORDER BY r.floor, r.room_number
")->fetchAll();

$base = '../';
$active = 'rooms';
$page_title = 'Rooms';
include '../includes/header.php';
?>

<div class="topbar"><h1>Rooms</h1></div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert success"><?= htmlspecialchars($_GET['msg']) ?></div>
<?php endif; ?>
<?php if (isset($_GET['err'])): ?>
    <div class="alert error"><?= htmlspecialchars($_GET['err']) ?></div>
<?php endif; ?>

<div class="card">
    <div class="actions-bar">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search rooms...">
        </div>
        <a href="add.php" class="btn accent">+ Add Room</a>
    </div>

    <?php if (count($rooms) === 0): ?>
        <div class="empty-state">No rooms added yet.</div>
    <?php else: ?>
    <table id="roomsTable">
        <thead>
            <tr><th>Room No.</th><th>Type</th><th>Floor</th><th>Occupancy</th><th>Rent / month</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($rooms as $r):
                $badge = $r['status'] === 'Available' ? 'green' : ($r['status'] === 'Full' ? 'orange' : 'red');
            ?>
            <tr>
                <td><?= htmlspecialchars($r['room_number']) ?></td>
                <td><?= htmlspecialchars($r['room_type']) ?></td>
                <td><?= htmlspecialchars($r['floor']) ?></td>
                <td><?= $r['occupied'] ?> / <?= $r['capacity'] ?></td>
                <td>₹<?= number_format($r['monthly_rent'], 2) ?></td>
                <td><span class="badge <?= $badge ?>"><?= $r['status'] ?></span></td>
                <td>
                    <a href="edit.php?id=<?= $r['id'] ?>" class="btn small secondary">Edit</a>
                    <a href="delete.php?id=<?= $r['id'] ?>" class="btn small danger confirm-delete" data-confirm="Delete this room? Students must be unassigned first if occupied.">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<script>liveSearch('searchInput', 'roomsTable');</script>

<?php include '../includes/footer.php'; ?>
