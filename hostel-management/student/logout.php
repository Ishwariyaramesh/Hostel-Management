<?php
require_once '../config.php';

// Unset student session values
unset($_SESSION['student_id']);
unset($_SESSION['student_name']);
unset($_SESSION['student_roll_no']);

// Redirect to student login
header('Location: login.php');
exit;
