<?php
require_once '../config.php';
require_login();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: list.php');
    exit;
}

$error = '';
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
    $status = $_POST['status'];

    if ($full_name === '' || $roll_no === '' || $admission_date === '') {
        $error = 'Name, roll number, and admission date are required.';
    } else {
        $check = $pdo->prepare("SELECT id FROM students WHERE roll_no = ? AND id != ?");
        $check->execute([$roll_no, $id]);
        if ($check->fetch()) {
            $error = 'Another student already uses this roll number.';
        } else {
            $oldRoomId = $student['room_id'];

            $stmt = $pdo->prepare("UPDATE students SET full_name=?, roll_no=?, email=?, phone=?, gender=?, address=?, room_id=?, admission_date=?, status=? WHERE id=?");
            $stmt->execute([$full_name, $roll_no, $email, $phone, $gender, $address, $room_id, $admission_date, $status, $id]);

            // Recalculate room statuses for old and new room
            foreach (array_filter([$oldRoomId, $room_id]) as $rid) {
                $occ = $pdo->prepare("SELECT COUNT(*) FROM students WHERE room_id=? AND status='Active'");
                $occ->execute([$rid]);
                $count = $occ->fetchColumn();
                $cap = $pdo->prepare("SELECT capacity FROM rooms WHERE id=?");
                $cap->execute([$rid]);
                $capacity = $cap->fetchColumn();
                $newStatus = $count >= $capacity ? 'Full' : 'Available';
                $pdo->prepare("UPDATE rooms SET status=? WHERE id=? AND status != 'Maintenance'")->execute([$newStatus, $rid]);
            }

            header('Location: list.php?msg=' . urlencode('Student updated successfully.'));
            exit;
        }
    }
}

$base = '../';
$active = 'students';
$page_title = 'Edit Student';
include '../includes/header.php';
?>

<div class="topbar"><h1>Edit Student</h1></div>

<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
    <form method="post">
        <div class="form-row">
            <div>
                <label>Full Name</label>
                <input type="text" name="full_name" required value="<?= htmlspecialchars($student['full_name']) ?>">
            </div>
            <div>
                <label>Roll Number</label>
                <input type="text" name="roll_no" required value="<?= htmlspecialchars($student['roll_no']) ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>">
            </div>
            <div>
                <label>Phone</label>
                <input type="tel" name="phone" value="<?= htmlspecialchars($student['phone']) ?>">
            </div>
        </div>

        <div class="form-row">
            <div>
                <label>Gender</label>
                <select name="gender">
                    <?php foreach (['Male','Female','Other'] as $g): ?>
                        <option value="<?= $g ?>" <?= $student['gender'] === $g ? 'selected' : '' ?>><?= $g ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Admission Date</label>
                <input type="date" name="admission_date" required value="<?= htmlspecialchars($student['admission_date']) ?>">
            </div>
        </div>

        <label>Address</label>
        <textarea name="address"><?= htmlspecialchars($student['address']) ?></textarea>

        <div class="form-row">
            <div>
                <label>Assign Room</label>
                <select name="room_id">
                    <option value="">-- No room assigned --</option>
                    <?php foreach ($rooms as $r):
                        $full = $r['occupied'] >= $r['capacity'] && $r['id'] != $student['room_id'];
                        $selected = $r['id'] == $student['room_id'];
                    ?>
                        <option value="<?= $r['id'] ?>" <?= $full ? 'disabled' : '' ?> <?= $selected ? 'selected' : '' ?>>
                            Room <?= htmlspecialchars($r['room_number']) ?> (<?= $r['room_type'] ?>) —
                            <?= $r['occupied'] ?>/<?= $r['capacity'] ?> occupied <?= $full ? '(FULL)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label>Status</label>
                <select name="status">
                    <option value="Active" <?= $student['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                    <option value="Left" <?= $student['status'] === 'Left' ? 'selected' : '' ?>>Left</option>
                </select>
            </div>
        </div>

        <button type="submit" class="btn">Update Student</button>
        <a href="list.php" class="btn secondary" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
