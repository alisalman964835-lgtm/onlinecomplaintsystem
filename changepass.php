
<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['ok' => false, 'message' => 'POST method required.'], 405);
}

$user = require_login();
$data = body();

$currentPassword = (string)($data['current_password'] ?? '');
$newPassword = (string)($data['new_password'] ?? '');
$confirmPassword = (string)($data['confirm_password'] ?? '');

if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
    respond(['ok' => false, 'message' => 'All fields are required.'], 400);
}

if (strlen($newPassword) < 8) {
    respond(['ok' => false, 'message' => 'New password must be at least 8 characters.'], 400);
}

if ($newPassword !== $confirmPassword) {
    respond(['ok' => false, 'message' => 'New passwords do not match.'], 400);
}

$q = $pdo->prepare('SELECT password_hash FROM users WHERE id = ? LIMIT 1');
$q->execute([$user['id']]);
$row = $q->fetch();

if (!$row || !password_verify($currentPassword, $row['password_hash'])) {
    respond(['ok' => false, 'message' => 'Current password is incorrect.'], 401);
}

$hash = password_hash($newPassword, PASSWORD_DEFAULT);

$update = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
$update->execute([$hash, $user['id']]);

respond(['ok' => true, 'message' => 'Password changed successfully.']);
