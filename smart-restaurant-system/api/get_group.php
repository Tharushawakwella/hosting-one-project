<?php
// API: Get group details by code
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/functions.php';

$code = isset($_GET['code']) ? trim($_GET['code']) : '';

if ($code === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Code is required']);
    exit;
}

$group = get_group_by_code($pdo, $code);
if (!$group) {
    http_response_code(404);
    echo json_encode(['error' => 'Group not found']);
    exit;
}

echo json_encode([
    'group_code' => $group['group_code'],
    'guide_name' => $group['guide_name'],
    'arrival_date' => $group['arrival_date'],
    'arrival_time' => $group['arrival_time'],
    'total_people' => (int) $group['total_people'],
    'status' => $group['status'],
]);

