<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_guide();

$id = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM groups WHERE id = ? AND guide_id = ?');
$stmt->execute([$id, $_SESSION['guide_id']]);
$group = $stmt->fetch();

if (!$group) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="dash-container text-center" style="max-width: 500px; margin: 0 auto; padding: 60px 20px;">
    <div style="text-align: center; margin-top: 100px;">
    <h1 style="color:var(--white); font-family:'Playfair Display', serif;">Member Join QR Code</h1>
    <p style="color:var(--text-muted);">Group Code: <strong style="color:var(--primary);"><?php echo e($group['group_code']); ?></strong></p>
    
    <div class="qr-box" 
         style="margin: 30px 0; background: var(--dark-light); padding: 30px; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); display: inline-block; border: 1px solid rgba(255,255,255,0.05);">
        <img src="<?php echo base_url(); ?>/<?php echo e($group['qr_link']); ?>" alt="QR Code" style="width: 300px; height: 300px; border-radius:10px;">
        <div style="margin-top: 15px;">
            <input type="hidden" id="shareUrl" value="<?php echo base_url() . '/group-menu.php?code=' . $group['group_code']; ?>">
            <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('shareUrl').value); alert('Link copied!');" class="btn btn-outline" style="border-color: var(--primary); color: var(--primary); padding: 8px 20px; font-size: 0.9rem; display:inline-flex; gap:8px; align-items:center; border-radius: 5px;">
                <i class="far fa-copy"></i> Copy Link
            </button>
        </div>

        <div style="margin-top: 40px;">
            <a href="dashboard.php" class="btn btn-primary" style="width: 100%;">Done</a>
        </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>