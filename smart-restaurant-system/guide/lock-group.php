<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_guide();

$groupId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($groupId > 0) {
    // 1. Verify if group belongs to current Guide
    $stmt = $pdo->prepare('SELECT * FROM groups WHERE id = :id AND guide_id = :gid');
    $stmt->execute(['id' => $groupId, 'gid' => $_SESSION['guide_id']]);
    $group = $stmt->fetch();

    if ($group && $group['status'] === 'OPEN') {

        // 2. Change status to 'LOCKED'
        $update = $pdo->prepare("UPDATE groups SET status = 'LOCKED' WHERE id = :id");
        $update->execute(['id' => $groupId]);

        // 3. Build WhatsApp Message using helper function
        $waMsg = get_order_whatsapp_message($pdo, $groupId);

        if ($waMsg !== '') {
            // 4. Redirect straight to WhatsApp API via phone loaded from settings
            $encodedText = rawurlencode($waMsg);
            $waLink = "https://api.whatsapp.com/send?phone=" . RESTAURANT_WHATSAPP . "&text=" . $encodedText;

            header("Location: " . $waLink);
            exit;
        }
    }
}

// Fallback to Dashboard after execution or on failure
redirect('dashboard.php');
?>