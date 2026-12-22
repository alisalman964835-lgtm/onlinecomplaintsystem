<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$host = 'localhost';
$db   = 'college_complaint_system';
$user = 'root';
$pass = ''; // Default XAMPP MySQL password is often blank. Change if you set one.

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false, 'message'=>'Database connection failed. Check XAMPP and api/config.php settings.']);
    exit;
}
function body(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : $_POST;
}
function respond(array $data, int $code=200): never {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function require_login(): array {
    if (empty($_SESSION['user'])) respond(['ok'=>false,'message'=>'Please log in first.'], 401);
    return $_SESSION['user'];
}
function require_admin(): array {
    $u = require_login();
    if (($u['role'] ?? '') !== 'admin') respond(['ok'=>false,'message'=>'Administrator access required.'], 403);
    return $u;
}
function clean_text($value, int $max=1500): string {
    $value = trim((string)$value);
    if (mb_strlen($value) > $max) $value = mb_substr($value, 0, $max);
    return $value;
}
