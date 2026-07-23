<?php
require_once '../config.php';
require_login();

$id = $_GET['id'] ?? 0;

$occ = $pdo->prepare("SELECT COUNT(*) FROM students WHERE room_id=? AND status='Active'");
$occ->execute([$id]);
$occupied = $occ->fetchColumn();

if ($occupied > 0) {
    header('Location: list.php?err=' . urlencode('Cannot delete: this room still has students assigned.'));
    exit;
}

$pdo->prepare("DELETE FROM rooms WHERE id=?")->execute([$id]);
header('Location: list.php?msg=' . urlencode('Room deleted.'));
exit;
