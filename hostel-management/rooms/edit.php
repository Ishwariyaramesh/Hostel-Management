<?php
require_once '../config.php';
require_login();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id=?");
$stmt->execute([$id]);
$room = $stmt->fetch();

if (!$room) {
    header('Location: list.php');
    exit;
}

$occ = $pdo->prepare("SELECT COUNT(*) FROM students WHERE room_id=? AND status='Active'");
$occ->execute([$id]);
$occupied = $occ->fetchColumn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = trim($_POST['room_number']);
    $room_type = $_POST['room_type'];
    $capacity = (int)$_POST['capacity'];
    $floor = (int)$_POST['floor'];
    $monthly_rent = (float)$_POST['monthly_rent'];
    $status = $_POST['status'];

    if ($room_number === '' || $capacity < 1) {
        $error = 'Room number and a valid capacity are required.';
    } elseif ($capacity < $occupied) {
        $error = "Capacity can't be less than current occupancy ($occupied students already assigned).";
    } else {
        $check = $pdo->prepare("SELECT id FROM rooms WHERE room_number=? AND id != ?");
        $check->execute([$room_number, $id]);
        if ($check->fetch()) {
            $error = 'Another room already uses this number.';
        } else {
            $stmt = $pdo->prepare("UPDATE rooms SET room_number=?, room_type=?, capacity=?, floor=?, monthly_rent=?, status=? WHERE id=?");
            $stmt->execute([$room_number, $room_type, $capacity, $floor, $monthly_rent, $status, $id]);
            header('Location: list.php?msg=' . urlencode('Room updated successfully.'));
            exit;
        }
    }
}

$base = '../';
$active = 'rooms';
$page_title = 'Edit Room';
include '../includes/header.php';
?>

<div class="topbar"><h1>Edit Room</h1></div>

<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
    <form method="post">
        <div class="form-row">
            <div>
                <label>Room Number</label>
                <input type="text" name="room_number" required value="<?= htmlspecialchars($room['room_number']) ?>">
            </div>
            <div>
                <label>Room Type</label>
                <select name="room_type">
                    <?php foreach (['Single','Double','Triple','Dormitory'] as $t): ?>
                        <option value="<?= $t ?>" <?= $room['room_type'] === $t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label>Capacity (currently <?= $occupied ?> occupied)</label>
                <input type="number" name="capacity" min="1" required value="<?= htmlspecialchars($room['capacity']) ?>">
            </div>
            <div>
                <label>Floor</label>
                <input type="number" name="floor" min="0" required value="<?= htmlspecialchars($room['floor']) ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label>Monthly Rent (₹)</label>
                <input type="number" step="0.01" name="monthly_rent" required value="<?= htmlspecialchars($room['monthly_rent']) ?>">
            </div>
            <div>
                <label>Status</label>
                <select name="status">
                    <?php foreach (['Available','Full','Maintenance'] as $s): ?>
                        <option value="<?= $s ?>" <?= $room['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <button type="submit" class="btn">Update Room</button>
        <a href="list.php" class="btn secondary" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
