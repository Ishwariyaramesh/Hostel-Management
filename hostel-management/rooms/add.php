<?php
require_once '../config.php';
require_login();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = trim($_POST['room_number']);
    $room_type = $_POST['room_type'];
    $capacity = (int)$_POST['capacity'];
    $floor = (int)$_POST['floor'];
    $monthly_rent = (float)$_POST['monthly_rent'];

    if ($room_number === '' || $capacity < 1) {
        $error = 'Room number and a valid capacity are required.';
    } else {
        $check = $pdo->prepare("SELECT id FROM rooms WHERE room_number=?");
        $check->execute([$room_number]);
        if ($check->fetch()) {
            $error = 'A room with this number already exists.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO rooms (room_number, room_type, capacity, floor, monthly_rent, status) VALUES (?,?,?,?,?, 'Available')");
            $stmt->execute([$room_number, $room_type, $capacity, $floor, $monthly_rent]);
            header('Location: list.php?msg=' . urlencode('Room added successfully.'));
            exit;
        }
    }
}

$base = '../';
$active = 'rooms';
$page_title = 'Add Room';
include '../includes/header.php';
?>

<div class="topbar"><h1>Add Room</h1></div>

<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
    <form method="post">
        <div class="form-row">
            <div>
                <label>Room Number</label>
                <input type="text" name="room_number" required value="<?= htmlspecialchars($_POST['room_number'] ?? '') ?>">
            </div>
            <div>
                <label>Room Type</label>
                <select name="room_type">
                    <option value="Single">Single</option>
                    <option value="Double" selected>Double</option>
                    <option value="Triple">Triple</option>
                    <option value="Dormitory">Dormitory</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div>
                <label>Capacity</label>
                <input type="number" name="capacity" min="1" required value="<?= htmlspecialchars($_POST['capacity'] ?? 2) ?>">
            </div>
            <div>
                <label>Floor</label>
                <input type="number" name="floor" min="0" required value="<?= htmlspecialchars($_POST['floor'] ?? 1) ?>">
            </div>
        </div>

        <label>Monthly Rent (₹)</label>
        <input type="number" step="0.01" name="monthly_rent" required value="<?= htmlspecialchars($_POST['monthly_rent'] ?? '') ?>">

        <button type="submit" class="btn">Save Room</button>
        <a href="list.php" class="btn secondary" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
