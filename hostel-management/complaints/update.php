<?php
require_once '../config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $new_status = $_POST['new_status'];

    if ($new_status === 'Resolved') {
        $stmt = $pdo->prepare("UPDATE complaints SET status=?, resolved_at=NOW() WHERE id=?");
    } else {
        $stmt = $pdo->prepare("UPDATE complaints SET status=? WHERE id=?");
    }
    $stmt->execute([$new_status, $id]);
}

header('Location: list.php?msg=' . urlencode('Complaint status updated.'));
exit;
