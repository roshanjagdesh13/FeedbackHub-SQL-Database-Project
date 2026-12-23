<?php
// Database configuration
define('DB_HOST', getenv('FEEDBACKHUB_DB_HOST') ?: '127.0.0.1');
define('DB_USER', getenv('FEEDBACKHUB_DB_USER') ?: 'root');
define('DB_PASS', (string)getenv('FEEDBACKHUB_DB_PASSWORD'));
define('DB_NAME', getenv('FEEDBACKHUB_DB_NAME') ?: 'feedback_system');
define('DB_PORT', (int)(getenv('FEEDBACKHUB_DB_PORT') ?: 3306));

// Create connection without exposing internal database details to visitors.
try {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
} catch (mysqli_sql_exception $error) {
    error_log('FeedbackHub database connection failed');
    http_response_code(503);
    exit('Database temporarily unavailable.');
}
if (!$conn) {
    http_response_code(503);
    exit('Database temporarily unavailable.');
}

// Set charset to utf8mb4
mysqli_set_charset($conn, "utf8mb4");

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Lax']);
    session_start();
}

function csrfField() {
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="' . htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') . '">';
}
function requireCsrf() {
    if (!is_string($_POST['csrf'] ?? null) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403);
        exit('Invalid form token. Return to the form and retry.');
    }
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
