<?php
// Database configuration
define('DB_HOST', getenv('FEEDBACKHUB_DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('FEEDBACKHUB_DB_USER') ?: 'root');
define('DB_PASS', (string)getenv('FEEDBACKHUB_DB_PASSWORD'));
define('DB_NAME', getenv('FEEDBACKHUB_DB_NAME') ?: 'feedback_system');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8mb4
mysqli_set_charset($conn, "utf8mb4");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($conn, $data) {
    return mysqli_real_escape_string($conn, trim($data));
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    return [
        'user_id' => $_SESSION['user_id'],
        'name' => $_SESSION['name'],
        'email' => $_SESSION['email'],
        'role' => $_SESSION['role']
    ];
}
?>
