<?php
require_once '../config.php';
require_login();

$students = $pdo->query("SELECT id, full_name, roll_no FROM students WHERE status='Active' ORDER BY full_name")->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $subject = trim($_POST['subject']);
    $description = trim($_POST['description']);

    if (!$student_id || $subject === '') {
        $error = 'Please select a student and enter a subject.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO complaints (student_id, subject, description, status) VALUES (?,?,?, 'Open')");
        $stmt->execute([$student_id, $subject, $description]);
        header('Location: list.php?msg=' . urlencode('Complaint filed successfully.'));
        exit;
    }
}

$base = '../';
$active = 'complaints';
$page_title = 'File Complaint';
include '../includes/header.php';
?>

<div class="topbar"><h1>File a Complaint</h1></div>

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

        <label>Subject</label>
        <input type="text" name="subject" required placeholder="e.g. Leaking tap in bathroom">

        <label>Description</label>
        <textarea name="description" placeholder="Add more details..."></textarea>

        <button type="submit" class="btn">Submit Complaint</button>
        <a href="list.php" class="btn secondary" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
