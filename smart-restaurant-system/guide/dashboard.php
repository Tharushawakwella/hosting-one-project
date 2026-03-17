<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/generate_qr.php';

require_guide();

$guideId = $_SESSION['guide_id'];

if (is_post()) {
    // 1. Initial Insert with Defaults
    $arrivalDate = date('Y-m-d');
    $arrivalTime = date('H:i:s');
    $pax = 1; // Default
    
    $stmt = $pdo->prepare('INSERT INTO groups (guide_id, arrival_date, arrival_time, total_people, status, created_at) VALUES (?, ?, ?, ?, ?, "OPEN", NOW())');
    $stmt->execute([$guideId, $arrivalDate, $arrivalTime, $pax, 'OPEN']);
    $groupId = $pdo->lastInsertId();

    // 2. Generate Random Code & QR
    $groupCode = strtoupper(bin2hex(random_bytes(3))); // e.g. A1B2C3
    $qrUrl = base_url() . '/group-menu.php?code=' . $groupCode;
    $qrFileName = $groupCode . '.png';
    $qrPath = __DIR__ . '/../uploads/qr/' . $qrFileName;
    
    // Ensure directory exists
    if (!is_dir(__DIR__ . '/../uploads/qr/')) {
        mkdir(__DIR__ . '/../uploads/qr/', 0777, true);
    }
    
    generate_qr_image($qrUrl, $qrPath);

    // 3. Update with Code & Link
    $stmt = $pdo->prepare('UPDATE groups SET group_code = ?, qr_link = ? WHERE id = ?');
    $stmt->execute([$groupCode, '/uploads/qr/' . $qrFileName, $groupId]);
    
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM groups WHERE guide_id = ? ORDER BY arrival_date DESC, arrival_time DESC');
$stmt->execute([$guideId]);
$groups = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    body {
        background: var(--dark);
        color: var(--text-main);
    }
    .dash-container {
        max-width: 1200px;
        margin: 120px auto 50px;
        padding: 0 20px;
    }
    .guide-instructions {
        background: var(--dark-light);
        border-left: 4px solid var(--primary);
        padding: 20px 25px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        border-top: 1px solid rgba(255,255,255,0.05);
        border-right: 1px solid rgba(255,255,255,0.05);
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .guide-instructions h3 {
        color: var(--white);
        margin-top: 0;
        margin-bottom: 15px;
        font-family: 'Playfair Display', serif;
    }
    .instruction-step {
        display: flex;
        align-items: flex-start;
        margin-bottom: 15px;
        font-size: 0.95rem;
        color: var(--text-main);
    }
    .step-num {
        background: var(--primary);
        color: var(--dark);
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-right: 15px;
        flex-shrink: 0;
    }
    .dash-header {
        background: var(--dark-light);
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid rgba(255,255,255,0.05);
    }
    .dash-header h1 {
        margin: 0;
        color: var(--white);
        font-family: 'Playfair Display', serif;
    }
    .stat-card {
        background: var(--dark-light);
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.05);
    }
    .stat-card h3 {
        color: var(--white);
        font-family: 'Playfair Display', serif;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
    .form-input {
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        color: var(--white);
        padding: 12px 15px;
        border-radius: 5px;
        width: 100%;
        font-family: 'Outfit', sans-serif;
    }
    .form-input::-webkit-calendar-picker-indicator {
        filter: invert(1);
    }
    .role-card {
        background: var(--dark-light);
        border-radius: 15px;
        border: 1px solid rgba(255,255,255,0.05);
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        transition: transform 0.3s;
    }
    .role-card:hover {
        transform: translateY(-5px);
    }
</style>

<div class="dash-container">
    <div class="dash-header">
        <h1>Guide Dashboard</h1>
        <a href="logout.php" class="btn btn-outline" style="border-color: #ff5e5e; color: #ff5e5e;">Logout</a>
    </div>

    <!-- INSTRUCTIONS BANNER -->
    <div class="guide-instructions">
        <h3>How to Manage Your Tour Group</h3>
        <div class="instruction-step">
            <div class="step-num">1</div>
            <div><strong>Create a Group:</strong> Click "Create Group & QR" below to instantly generate a new virtual table and QR code.</div>
        </div>
        <div class="instruction-step">
            <div class="step-num">2</div>
            <div><strong>Share with Guests:</strong> Click <em>"Show QR"</em> and let your group scan it. They can then select their individual meals directly on their phones.</div>
        </div>
        <div class="instruction-step">
            <div class="step-num">3</div>
            <div><strong>Review & Lock:</strong> Click <em>"Orders"</em> to view what everyone chose. Once everything is correct, click <strong>"Lock & Submit"</strong>. No further changes can be made, and the order will be sent to the restaurant via WhatsApp.</div>
        </div>
    </div>

    <div class="stat-card" style="margin-bottom: 40px; text-align: center;">
        <h3 style="margin-top:0; border-bottom:none;">Need a new group code?</h3>
        <p style="color:var(--text-muted); margin-bottom: 25px;">Click the button below to instantly generate a virtual table and QR code for your next tour group.</p>
        <form method="post">
            <input type="hidden" name="create_group" value="1">
            <button type="submit" class="btn btn-primary" style="padding: 15px 40px; font-size: 1.1rem;"><i class="fas fa-plus-circle"></i> Create Group & QR</button>
        </form>
    </div>

    <div class="grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap:25px;">
        <?php foreach ($groups as $g): ?>
            <div class="role-card" style="text-align: left; padding: 25px;">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom: 20px;">
                    <span style="background:rgba(212,175,55,0.1); color:var(--primary); padding: 5px 12px; border-radius: 50px; font-weight:700; border: 1px solid rgba(212,175,55,0.3);"><?php echo e($g['group_code']); ?></span>
                    <span style="font-size: 0.8rem; color: <?php echo $g['status'] == 'OPEN' ? '#4CAF50' : '#F44336'; ?>; font-weight: 700; padding: 4px 10px; border-radius: 4px; background: rgba(255,255,255,0.05);"><?php echo e($g['status']); ?></span>
                </div>
                
                <p style="margin: 5px 0;"><strong>Created:</strong> <?php echo date('M d, g:i A', strtotime($g['created_at'])); ?></p>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 25px;">
                    <a href="view-group.php?id=<?php echo $g['id']; ?>" class="btn btn-outline" style="color:var(--white); border-color:rgba(255,255,255,0.2); font-size: 0.8rem; padding: 10px; display:flex; justify-content:center; align-items:center; gap:5px;"><i class="fas fa-list"></i> Orders</a>
                    <a href="generate_qr.php?id=<?php echo $g['id']; ?>" class="btn btn-primary" style="font-size: 0.8rem; padding: 10px; display:flex; justify-content:center; align-items:center; gap:5px;"><i class="fas fa-qrcode"></i> Show QR</a>
                </div>
                
                <?php if($g['status'] == 'OPEN'): ?>
                    <div style="margin-top: 10px;">
                        <a href="lock-group.php?id=<?php echo $g['id']; ?>" class="btn" style="width:100%; text-align:center; background: #ff5e5e; color:white; font-size: 0.8rem;" onclick="return confirm('Send to kitchen and LOCK?')">Lock & Submit</a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>