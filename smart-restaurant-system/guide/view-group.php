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

$consolidated = get_consolidated_order($pdo, $id);
$members_stmt = $pdo->prepare('SELECT m.name, mi.name as item, o.quantity FROM members m JOIN orders o ON o.member_id = m.id JOIN menu_items mi ON o.menu_item_id = mi.id WHERE m.group_id = ?');
$members_stmt->execute([$id]);
$orders = $members_stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    body {
        background: var(--dark);
        color: var(--text-main);
    }
    .dash-header {
        background: var(--dark-light);
        padding: 25px 30px;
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
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.05);
        height: 100%;
    }
    .stat-card h3 {
        color: var(--primary);
        font-family: 'Playfair Display', serif;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }
</style>

<div class="dash-container">
    <div class="dash-header">
        <h1><i class="fas fa-users" style="color:var(--primary); margin-right:10px;"></i> Group: <span style="color:var(--primary);"><?php echo e($group['group_code']); ?></span></h1>
        <a href="dashboard.php" class="btn btn-outline" style="color:var(--white); border-color:rgba(255,255,255,0.2);"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:30px;">
        <div class="stat-card">
            <h3 style="margin-top:0;"><i class="fas fa-receipt"></i> Kitchen Summary</h3>
            <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 20px;">This is the total combined order that will be sent to the kitchen when you lock the group.</p>
            <table style="width:100%; border-collapse:collapse;">
                <?php foreach ($consolidated as $c): ?>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <td style="padding:15px 10px; color:var(--white); font-weight:600;"><?php echo e($c['name']); ?></td>
                        <td style="text-align:right; padding:15px 10px;"><span style="background:var(--primary); color:var(--dark); padding: 5px 12px; border-radius: 20px; font-weight: bold;"><?php echo $c['total_qty']; ?></span></td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($consolidated)): ?>
                    <tr><td colspan="2" style="color:var(--text-muted); padding:20px 0; text-align:center;">No items have been ordered yet.</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="stat-card">
            <h3 style="margin-top:0;"><i class="fas fa-user-check"></i> Individual Choices</h3>
            <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 20px;">What each individual guest has selected.</p>
            <div style="max-height: 500px; overflow-y: auto; padding-right: 10px;">
                <?php foreach ($orders as $o): ?>
                    <div style="margin-bottom:15px; border:1px solid rgba(255,255,255,0.05); background: rgba(255,255,255,0.02); padding:15px; border-radius:8px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <strong style="color:var(--white); display:block; margin-bottom:5px; font-size:1.05rem;"><i class="fas fa-user" style="color:var(--primary); font-size:0.8rem; margin-right:5px;"></i> <?php echo e($o['name']); ?></strong>
                            <span style="color:var(--text-main);"><?php echo e($o['item']); ?></span>
                        </div>
                        <div style="font-weight:bold; color:var(--white); background: rgba(255,255,255,0.1); width: 35px; height: 35px; display:flex; align-items:center; justify-content:center; border-radius:50%;">
                            <?php echo $o['quantity']; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if(empty($orders)): ?>
                    <div style="color:var(--text-muted); padding:20px 0; text-align:center;">Guests have not placed any orders yet.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>