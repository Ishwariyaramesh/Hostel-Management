<?php
// ============================================
// Database Configuration
// ============================================
// Update these values to match your local MySQL setup (e.g. XAMPP defaults below)

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'hostel_management');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage() .
        "<br>Make sure MySQL is running and you've imported database.sql");
}

// Start session on every page that includes this file
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: require login for protected admin pages
function require_login() {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: /login.php');
        exit;
    }
}

// Helper: require login for student portal pages
function require_student_login() {
    if (!isset($_SESSION['student_id'])) {
        header('Location: /student/login.php');
        exit;
    }
}

// Helper: base path so links work regardless of subfolder depth
define('BASE_URL', '');
