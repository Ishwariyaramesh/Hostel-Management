<?php
require_once '../config.php';
require_student_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_SESSION['student_id'];
    $subject = trim($_POST['subject'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($subject === '' || $description === '') {
        header('Location: index.php?err=' . urlencode('Please fill in both the subject and description.'));
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO complaints (student_id, subject, description, status) VALUES (?, ?, ?, 'Open')");
        $stmt->execute([$student_id, $subject, $description]);
        
        header('Location: index.php?msg=' . urlencode('Your complaint has been submitted successfully.'));
        exit;
    } catch (PDOException $e) {
        header('Location: index.php?err=' . urlencode('Database error: ' . $e->getMessage()));
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
