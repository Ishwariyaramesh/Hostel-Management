<?php
require_once '../config.php';
require_login();

$students = $pdo->query("SELECT id, full_name, roll_no FROM students WHERE status='Active' ORDER BY full_name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $amount = (float)$_POST['amount'];
    $month_for = trim($_POST['month_for']);
    $due_date = $_POST['due_date'];

    if (!$student_id || $amount <= 0 || $month_for === '') {
        $error = 'Please select a student, valid amount, and month.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO fees (student_id, amount, month_for, due_date, status) VALUES (?,?,?,?, 'Pending')");
        $stmt->execute([$student_id, $amount, $month_for, $due_date ?: null]);
        header('Location: list.php?msg=' . urlencode('Fee record added.'));
        exit;
    }
}

$base = '../';
$active = 'fees';
$page_title = 'Add Fee Record';
include '../includes/header.php';
?>

<div class="topbar"><h1>Add Fee Record</h1></div>

<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card">
    <form method="post">
        <label>Student</label>
        <select name="student_id" required>
            <option value="">-- Select student --</option>
            <?php foreach ($students as $s): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['full_name']) ?> (<?= htmlspecialchars($s['roll_no']) ?>)</option>
            <?php endforeach; ?>
        </select>

        <div class="form-row">
            <div>
                <label>Amount (₹)</label>
                <input type="number" step="0.01" name="amount" required>
            </div>
            <div>
                <label>Month / Period (e.g. "August 2026")</label>
                <input type="text" name="month_for" required>
            </div>
        </div>

        <label>Due Date</label>
        <input type="date" name="due_date">

        <button type="submit" class="btn">Save Fee Record</button>
        <a href="list.php" class="btn secondary" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
