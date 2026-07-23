<?php
require_once '../config.php';
require_login();

$id = $_GET['id'] ?? 0;
$pdo->prepare("DELETE FROM fees WHERE id=?")->execute([$id]);

header('Location: list.php?msg=' . urlencode('Fee record deleted.'));
exit;
