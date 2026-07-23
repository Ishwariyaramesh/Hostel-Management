<?php
require_once '../config.php';
require_login();

$error = '';

// Rooms with current occupancy vs capacity
$rooms = $pdo->query("
    SELECT r.*, (SELECT COUNT(*) FROM students s WHERE s.room_id = r.id AND s.status='Active') AS occupied
    FROM rooms r ORDER BY r.room_number
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $roll_no = trim($_POST['roll_no']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $address = trim($_POST['address']);
    $room_id = $_POST['room_id'] ?: null;
    $admission_date = $_POST['admission_date'];

    if ($full_name === '' || $roll_no === '' || $admission_date === '') {
        $error = 'Name, roll number, and admission date are required.';
    } else {
        // check roll number uniqueness
        $check = $pdo->prepare("SELECT id FROM students WHERE roll_no = ?");
        $check->execute([$roll_no]);
        if ($check->fetch()) {
            $error = 'A student with this roll number already exists.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO students (full_name, roll_no, email, phone, gender, address, room_id, admission_date)
                                    VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([$full_name, $roll_no, $email, $phone, $gender, $address, $room_id, $admission_date]);

            // Update room status if now full
            if ($room_id) {
                $occ = $pdo->prepare("SELECT COUNT(*) FROM students WHERE room_id=? AND status='Active'");
                $occ->execute([$room_id]);
                $count = $occ->fetchColumn();
                $cap = $pdo->prepare("SELECT capacity FROM rooms WHERE id=?");
                $cap->execute([$room_id]);
                $capacity = $cap->fetchColumn();
                if ($count >= $capacity) {
                    $pdo->prepare("UPDATE rooms SET status='Full' WHERE id=?")->execute([$room_id]);
                }
            }

            header('Location: list.php?msg=' . urlencode('Student added successfully.'));
            exit;
        }
    }
}

$base = '../';
$active = 'students';
$page_title = 'Add Student';
include '../includes/header.php';
?>

<div class="topbar"><h1>Add Student</h1></div>

<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
    <form method="post">
        <div class="form-row">
            <div>
                <label>Full Name</label>
                <input type="text" name="full_name" required value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
            </div>
            <div>
                <label>Roll Number</label>
                <input type="text" name="roll_no" required value="<?= htmlspecialchars($_POST['roll_no'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div>
                <label>Phone</label>
                <input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label>Gender</label>
                <select name="gender">
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div>
                <label>Admission Date</label>
                <input type="date" name="admission_date" required value="<?= htmlspecialchars($_POST['admission_date'] ?? date('Y-m-d')) ?>">
            </div>
        </div>

        <label>Address</label>
        <textarea name="address"><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>

        <label>Assign Room</label>
        <select name="room_id">
            <option value="">-- No room assigned --</option>
            <?php foreach ($rooms as $r): $full = $r['occupied'] >= $r['capacity']; ?>
                <option value="<?= $r['id'] ?>" <?= $full ? 'disabled' : '' ?>>
                    Room <?= htmlspecialchars($r['room_number']) ?> (<?= $r['room_type'] ?>) —
                    <?= $r['occupied'] ?>/<?= $r['capacity'] ?> occupied <?= $full ? '(FULL)' : '' ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">Save Student</button>
        <a href="list.php" class="btn secondary" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
