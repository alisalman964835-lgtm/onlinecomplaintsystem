<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(['ok' => false, 'message' => 'POST required.'], 405);
}

require_admin();

$data = body();
$id = trim((string)($data['complaint_id'] ?? ''));
$status = trim((string)($data['status'] ?? ''));

$allowed = ['Pending', 'In Progress', 'Resolved', 'Rejected'];

if ($id === '' || !in_array($status, $allowed, true)) {
    respond(['ok' => false, 'message' => 'Invalid complaint ID or status.'], 422);
}

$stmt = $pdo->prepare(
    'UPDATE complaints SET status = ? WHERE complaint_code = ?'
);
$stmt->execute([$status, $id]);

if ($stmt->rowCount() === 0) {
    $check = $pdo->prepare(
        'SELECT id FROM complaints WHERE complaint_code = ?'
    );
    $check->execute([$id]);

    if (!$check->fetch()) {
        respond(['ok' => false, 'message' => 'Complaint not found.'], 404);
    }
}

respond(['ok' => true, 'message' => 'Complaint status updated.']);