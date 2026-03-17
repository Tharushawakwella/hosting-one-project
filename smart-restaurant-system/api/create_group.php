<?php
// API: Create group (for future SPA/mobile use)
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/generate_qr.php';

if (!isset($_SESSION['guide_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!is_post()) {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$arrivalDate = isset($_POST['arrival_date']) ? trim($_POST['arrival_date']) : '';
$arrivalTime = isset($_POST['arrival_time']) ? trim($_POST['arrival_time']) : '';
$totalPeople = isset($_POST['total_people']) ? (int) $_POST['total_people'] : 0;

if ($arrivalDate === '' || $arrivalTime === '' || $totalPeople <= 0) {
    http_response_code(422);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$stmt = $pdo->prepare('INSERT INTO groups (guide_id, arrival_date, arrival_time, total_people, status) 
                       VALUES (:gid, :date, :time, :people, "OPEN")');
$stmt->execute([
    'gid' => $_SESSION['guide_id'],
    'date' => $arrivalDate,
    'time' => $arrivalTime,
    'people' => $totalPeople,
]);

$groupId = (int) $pdo->lastInsertId();
$groupCode = generate_group_code($groupId);

$qrUrl = base_url() . '/group-menu.php?code=' . urlencode($groupCode);
$qrFileName = $groupCode . '.png';
$qrPath = __DIR__ . '/../uploads/qr/' . $qrFileName;
generate_qr_image($qrUrl, $qrPath);

$stmt = $pdo->prepare('UPDATE groups SET group_code = :code, qr_link = :qr WHERE id = :id');
$stmt->execute([
    'code' => $groupCode,
    'qr' => '/smart-restaurant-system/uploads/qr/' . $qrFileName,
    'id' => $groupId,
]);

echo json_encode([
    'success' => true,
    'group_id' => $groupId,
    'group_code' => $groupCode,
    'qr_link' => '/smart-restaurant-system/uploads/qr/' . $qrFileName,
    'qr_url' => $qrUrl,
]);

