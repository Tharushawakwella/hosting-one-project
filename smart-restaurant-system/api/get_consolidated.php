<?php
// API: Get consolidated order for a group
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/functions.php';

$groupCode = isset($_GET['code']) ? trim($_GET['code']) : '';

if ($groupCode === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Code is required']);
    exit;
}

$group = get_group_by_code($pdo, $groupCode);
if (!$group) {
    http_response_code(404);
    echo json_encode(['error' => 'Group not found']);
    exit;
}

$data = get_consolidated_order($pdo, (int) $group['id']);

echo json_encode([
    'group_code' => $group['group_code'],
    'items' => $data,
]);

