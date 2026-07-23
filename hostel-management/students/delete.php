<?php
require_once '../config.php';
require_login();

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT room_id FROM students WHERE id=?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if ($student) {
    $pdo->prepare("DELETE FROM students WHERE id=?")->execute([$id]);

    // Free up room status if applicable
    if ($student['room_id']) {
        $pdo->prepare("UPDATE rooms SET status='Available' WHERE id=? AND status='Full'")->execute([$student['room_id']]);
    }
}

header('Location: list.php?msg=' . urlencode('Student deleted.'));
exit;
