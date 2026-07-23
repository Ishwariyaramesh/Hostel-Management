<?php
require_once '../config.php';
require_student_login();

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];
$student_roll_no = $_SESSION['student_roll_no'];

// Fetch student details along with their room
$stmt = $pdo->prepare("
    SELECT s.*, r.room_number, r.room_type 
    FROM students s 
    LEFT JOIN rooms r ON s.room_id = r.id 
    WHERE s.id = ?
");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

// Fetch complaints filed by this student
$stmt = $pdo->prepare("SELECT * FROM complaints WHERE student_id = ? ORDER BY id DESC");
$stmt->execute([$student_id]);
$complaints = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
$err = $_GET['err'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Portal - Hostel Lily</title>
<link rel="stylesheet" href="../css/style.css">
<style>
    /* Custom overrides for student layout */
    .student-header {
        background: var(--primary-dark);
        color: #fff;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: var(--shadow);
    }
    .student-header h1 {
        font-size: 20px;
        margin: 0;
    }
    .student-header h1 span {
        color: var(--accent);
    }
    .student-container {
        max-width: 1100px;
        margin: 30px auto;
        padding: 0 20px;
    }
    .profile-summary {
        background: var(--card-bg);
        border-radius: var(--radius);
        padding: 20px;
        margin-bottom: 25px;
        box-shadow: var(--shadow);
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        border-left: 4px solid var(--primary);
    }
    .profile-item {
        flex: 1;
        min-width: 150px;
    }
    .profile-item label {
        display: block;
        font-size: 12px;
        color: var(--muted);
        text-transform: uppercase;
        margin-bottom: 5px;
        font-weight: bold;
    }
    .profile-item span {
        font-size: 16px;
        font-weight: 600;
        color: var(--text);
    }
    .portal-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 25px;
    }
    @media (max-width: 768px) {
        .portal-grid {
            grid-template-columns: 1fr;
        }
        .student-header {
            flex-direction: column;
            gap: 10px;
            text-align: center;
            padding: 20px;
        }
    }
    .logout-btn {
        background: rgba(255,255,255,0.15);
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        transition: 0.2s;
    }
    .logout-btn:hover {
        background: var(--danger);
        color: #fff;
    }
</style>
</head>
<body>

<header class="student-header">
    <h1>🏠 Hostel <span>Lily</span> <small style="font-size: 12px; opacity: 0.8; font-weight: normal; margin-left: 8px; border-left: 1px solid rgba(255,255,255,0.3); padding-left: 8px;">Student Portal</small></h1>
    <div style="display: flex; align-items: center; gap: 15px;">
        <span style="font-size: 14px; opacity: 0.9;">Welcome, <strong><?= htmlspecialchars($student_name) ?></strong></span>
        <a href="logout.php" class="logout-btn">⎋ Logout</a>
    </div>
</header>

<div class="student-container">
    <?php if ($msg): ?>
        <div class="alert success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($err): ?>
        <div class="alert error"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <!-- Profile & Room Summary -->
    <div class="profile-summary">
        <div class="profile-item">
            <label>Name</label>
            <span><?= htmlspecialchars($student['full_name']) ?></span>
        </div>
        <div class="profile-item">
            <label>Roll Number</label>
            <span><?= htmlspecialchars($student['roll_no']) ?></span>
        </div>
        <div class="profile-item">
            <label>Assigned Room</label>
            <span><?= $student['room_number'] ? 'Room ' . htmlspecialchars($student['room_number']) : 'No Room Assigned' ?></span>
        </div>
        <div class="profile-item">
            <label>Room Type</label>
            <span><?= $student['room_type'] ? htmlspecialchars($student['room_type']) : '—' ?></span>
        </div>
        <div class="profile-item">
            <label>Admission Date</label>
            <span><?= htmlspecialchars($student['admission_date']) ?></span>
        </div>
    </div>

    <div class="portal-grid">
        <!-- List of past complaints -->
        <div class="card">
            <h2>Your Complaints & Maintenance Requests</h2>
            <?php if (count($complaints) === 0): ?>
                <div class="empty-state">You have not submitted any complaints yet.</div>
            <?php else: ?>
                <table style="width:100%; border-collapse:collapse; margin-top:15px;">
                    <thead>
                        <tr>
                            <th style="text-align:left;">Subject</th>
                            <th style="text-align:left;">Description</th>
                            <th>Status</th>
                            <th>Submitted On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($complaints as $c): 
                            $badge = $c['status'] === 'Resolved' ? 'green' : ($c['status'] === 'In Progress' ? 'orange' : 'red');
                        ?>
                        <tr>
                            <td style="font-weight: 600;"><?= htmlspecialchars($c['subject']) ?></td>
                            <td><?= nl2br(htmlspecialchars($c['description'])) ?></td>
                            <td style="text-align: center;"><span class="badge <?= $badge ?>"><?= $c['status'] ?></span></td>
                            <td style="text-align: center; font-size: 13px; color: var(--muted);"><?= htmlspecialchars(date('d M Y, h:i A', strtotime($c['created_at']))) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- File a new complaint -->
        <div class="card">
            <h2>File a New Complaint</h2>
            <p style="font-size: 13px; color: var(--muted); margin-bottom: 20px;">Use this form to submit maintenance requests or other concerns. Our hostel administrators will address them as soon as possible.</p>
            <form action="add_complaint.php" method="POST">
                <label style="font-weight: 600; font-size: 14px;">Subject</label>
                <input type="text" name="subject" placeholder="e.g. Broken fan, Leaking faucet" required style="width: 100%; padding: 10px; margin-top: 5px; margin-bottom: 15px; border: 1px solid var(--border); border-radius: var(--radius);">

                <label style="font-weight: 600; font-size: 14px;">Description / Details</label>
                <textarea name="description" placeholder="Describe the issue in detail, including room spot if necessary..." required style="width: 100%; height: 120px; padding: 10px; margin-top: 5px; margin-bottom: 20px; border: 1px solid var(--border); border-radius: var(--radius); resize: vertical; font-family: inherit;"></textarea>

                <button type="submit" class="btn full">Submit Complaint</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
