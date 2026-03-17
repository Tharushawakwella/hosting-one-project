<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_guide();

$groupId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($groupId > 0) {
    // 1. Verify group ownership
    $stmt = $pdo->prepare('SELECT * FROM groups WHERE id = :id AND guide_id = :gid');
    $stmt->execute(['id' => $groupId, 'gid' => $_SESSION['guide_id']]);
    $group = $stmt->fetch();

    if ($group) {
        // 2. Delete QR image from filesystem
        if (!empty($group['qr_link'])) {
            $qrPath = __DIR__ . '/../' . $group['qr_link'];
            if (file_exists($qrPath)) {
                unlink($qrPath); // Delete file
            }
        }

        // 3. Delete database records (Orders/Members)
        $pdo->prepare('DELETE FROM orders WHERE group_id = :id')->execute(['id' => $groupId]);
        $pdo->prepare('DELETE FROM members WHERE group_id = :id')->execute(['id' => $groupId]);

        // Group එක මකන්න
        $del = $pdo->prepare('DELETE FROM groups WHERE id = :id');
        $del->execute(['id' => $groupId]);
    }
}

// Back to dashboard
redirect('dashboard.php');
?>