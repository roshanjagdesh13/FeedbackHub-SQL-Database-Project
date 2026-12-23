<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/db.php';
$email = getenv('FEEDBACKHUB_ADMIN_EMAIL') ?: '';
$password = getenv('FEEDBACKHUB_ADMIN_PASSWORD') ?: '';
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100 || strlen($password) < 12 || strlen($password) > 72) {
    fwrite(STDERR, "Provide a valid FEEDBACKHUB_ADMIN_EMAIL and a 12–72 byte FEEDBACKHUB_ADMIN_PASSWORD.\n");
    exit(1);
}
$name = 'Administrator';
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,'admin')");
$stmt->bind_param('sss', $name, $email, $hash);
try { $stmt->execute(); echo "Admin created.\n"; }
catch (mysqli_sql_exception $e) { fwrite(STDERR, "Admin not created; check existing email and database configuration.\n"); exit(1); }
