<?php
require_once '../config.php';
require_login();

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("UPDATE fees SET status='Paid', paid_date=CURDATE() WHERE id=?");
$stmt->execute([$id]);

header('Location: list.php?msg=' . urlencode('Fee marked as paid.'));
exit;
