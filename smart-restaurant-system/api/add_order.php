<?php
// API: Add an order for a group member
header('Content-Type: application/json');

require_once __DIR__ . '/../includes/functions.php';

if (!is_post()) {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$groupCode = isset($_POST['group_code']) ? trim($_POST['group_code']) : '';
$memberName = isset($_POST['name']) ? trim($_POST['name']) : '';
$country = isset($_POST['country']) ? trim($_POST['country']) : '';
$items = isset($_POST['items']) ? $_POST['items'] : [];

if ($groupCode === '' || $memberName === '' || !is_array($items) || !$items) {
    http_response_code(422);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$group = get_group_by_code($pdo, $groupCode);
if (!$group) {
    http_response_code(404);
    echo json_encode(['error' => 'Group not found']);
    exit;
}

ensure_group_open($group);

// Create member
$stmt = $pdo->prepare('INSERT INTO members (group_id, name, country) VALUES (:gid, :name, :country)');
$stmt->execute([
    'gid' => $group['id'],
    'name' => $memberName,
    'country' => $country,
]);
$memberId = (int) $pdo->lastInsertId();

$ins = $pdo->prepare('INSERT INTO orders (group_id, member_id, menu_item_id, quantity) 
                      VALUES (:gid, :mid, :item, :qty)');

foreach ($items as $itemId => $qty) {
    $qty = (int) $qty;
    if ($qty > 0) {
        $ins->execute([
            'gid' => $group['id'],
            'mid' => $memberId,
            'item' => (int) $itemId,
            'qty' => $qty,
        ]);
    }
}

echo json_encode(['success' => true, 'member_id' => $memberId]);

