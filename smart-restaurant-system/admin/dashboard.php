<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

// Action: Complete Walk-in Order
if (isset($_GET['complete_walkin'])) {
    $orderId = (int) $_GET['complete_walkin'];
    $stmt = $pdo->prepare("UPDATE walkin_orders SET status = 'COMPLETED' WHERE id = :id");
    $stmt->execute(['id' => $orderId]);
    header("Location: dashboard.php");
    exit;
}

require_once __DIR__ . '/../includes/header.php';

$baseUrl = base_url();
date_default_timezone_set('Asia/Colombo');
$today = date('Y-m-d');

// 1. Today's Tourist Groups
$stmt = $pdo->prepare('SELECT g.*, gu.name AS guide_name FROM `groups` g JOIN guides gu ON g.guide_id = gu.id WHERE g.arrival_date = :today ORDER BY g.arrival_time ASC');
$stmt->execute(['today' => $today]);
$todaysGroups = $stmt->fetchAll();

// 2. Active Group Orders
$stmt = $pdo->query("SELECT g.id as group_id, g.group_code, g.arrival_date, g.arrival_time, g.status, gu.name as guide_name, COUNT(o.id) as total_items_ordered, COALESCE(SUM(o.quantity), 0) as total_qty FROM `groups` g JOIN guides gu ON g.guide_id = gu.id LEFT JOIN orders o ON o.group_id = g.id GROUP BY g.id ORDER BY g.created_at DESC LIMIT 20");
$activeOrderGroups = $stmt->fetchAll();

// 3. Pending Walk-in Orders
$stmt = $pdo->query("SELECT * FROM walkin_orders WHERE status = 'PENDING' ORDER BY created_at ASC");
$pendingWalkins = $stmt->fetchAll();

$latest_walkin_id = 0;
foreach ($pendingWalkins as &$wo) {
    if ($wo['id'] > $latest_walkin_id)
        $latest_walkin_id = $wo['id'];
    $st = $pdo->prepare("SELECT woi.quantity, m.name, woi.item_options FROM walkin_order_items woi JOIN menu_items m ON woi.menu_item_id = m.id WHERE woi.order_id = ?");
    $st->execute([$wo['id']]);
    $wo['items'] = $st->fetchAll();
}
unset($wo);

// 4. Recent History
$stmt = $pdo->query("SELECT * FROM walkin_orders WHERE status = 'COMPLETED' ORDER BY created_at DESC LIMIT 15");
$historyWalkins = $stmt->fetchAll();
?>

<style>
    body {
        background: var(--dark);
        color: var(--text-main);
    }

    .dash-container {
        padding: 40px;
        max-width: 1200px;
        margin: 80px auto 0;
    }

    .dash-header {
        background: var(--dark-light);
        padding: 30px;
        border-radius: 20px;
        box-shadow: var(--shadow);
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        border-left: 5px solid var(--primary);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: var(--dark-light);
        padding: 25px;
        border-radius: 20px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: var(--transition);
        text-decoration: none;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .tab-nav {
        display: flex;
        gap: 15px;
        margin-bottom: 30px;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        overflow-x: auto;
        scrollbar-width: none;
    }

    .tab-btn {
        padding: 15px 25px;
        font-weight: 600;
        color: var(--text-muted);
        background: transparent;
        border: none;
        cursor: pointer;
        border-radius: 10px 10px 0 0;
        transition: var(--transition);
        font-family: 'Outfit', sans-serif;
        font-size: 1.05rem;
    }

    .tab-btn.active {
        color: var(--white);
        background: var(--dark-light);
        border-bottom: 3px solid var(--primary);
    }

    .order-card {
        background: var(--dark-light);
        border-radius: 15px;
        padding: 25px;
        box-shadow: var(--shadow);
        margin-bottom: 20px;
    }

    @media (max-width: 768px) {
        .dash-container {
            padding: 20px;
        }

        .dash-header {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }

        .tab-btn {
            padding: 10px 15px;
            font-size: 0.9rem;
        }

        .table-responsive {
            overflow-x: auto;
        }
    }
</style>

<div class="dash-container">
    <div class="dash-header">
        <div>
            <h1 style="margin:0; font-family:'Playfair Display', serif; color:var(--white);">Admin Dashboard</h1>
            <p class="text-muted" style="margin:5px 0 0;">Management Central</p>
        </div>
        <div style="display:flex; gap:10px;">
            <a href="logout.php" class="btn" style="background: rgba(244,67,54,0.1); color: #ff5e5e; border: 1px solid rgba(244,67,54,0.3);">Logout</a>
        </div>
    </div>

    <div class="stats-grid">
        <a href="manage-menu.php" class="stat-card">
            <div class="stat-icon" style="background: rgba(212,175,55,0.1); color: var(--primary);"><i
                    class="fas fa-utensils"></i></div>
            <div>
                <h4 style="margin:0;">Menu Items</h4>
                <p class="text-muted" style="margin:0; font-size:0.8rem;">Edit Catalog</p>
            </div>
        </a>
        <a href="settings.php" class="stat-card">
            <div class="stat-icon" style="background: rgba(40,167,69,0.1); color: #28a745;"><i
                    class="fab fa-whatsapp"></i></div>
            <div>
                <h4 style="margin:0;">WhatsApp</h4>
                <p class="text-muted" style="margin:0; font-size:0.8rem;">Settings</p>
            </div>
        </a>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(26,26,26,0.1); color: var(--dark);"><i
                    class="fas fa-users"></i></div>
            <div>
                <h4 style="margin:0;"><?php echo count($todaysGroups); ?></h4>
                <p class="text-muted" style="margin:0; font-size:0.8rem;">Groups Today</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(255,193,7,0.1); color: #856404;"><i
                    class="fas fa-concierge-bell"></i></div>
            <div>
                <h4 style="margin:0;"><?php echo count($pendingWalkins); ?></h4>
                <p class="text-muted" style="margin:0; font-size:0.8rem;">Pending</p>
            </div>
        </div>
    </div>

    <div class="tab-nav">
        <button class="tab-btn active" onclick="openTab('tab-walkin', this)">🛎️ Walk-in Orders</button>
        <button class="tab-btn" onclick="openTab('tab-groups', this)">🚌 Tourist Groups</button>
        <button class="tab-btn" onclick="openTab('tab-history', this)">📜 History</button>
    </div>

    <div id="tab-walkin" class="tab-content">
        <div class="walkin-grid"
            style="display:grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px;">
            <?php foreach ($pendingWalkins as $wo): ?>
                <div class="order-card" style="border-top: 5px solid var(--primary);">
                    <div
                        style="display:flex; justify-content:space-between; margin-bottom:15px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom:10px;">
                        <strong>Table <?php echo e($wo['table_number']); ?></strong>
                        <span
                            style="font-size:0.8rem; color:#999;"><?php echo date('H:i', strtotime($wo['created_at'])); ?></span>
                    </div>
                    <?php foreach ($wo['items'] as $it): ?>
                        <div style="margin-bottom:8px;">
                            <strong><?php echo $it['quantity']; ?>x</strong> <?php echo e($it['name']); ?>
                            <?php if ($it['item_options']): ?><br><small
                                    style="color:var(--primary); background:#fff9e6; padding: 2px 5px;"><?php echo e($it['item_options']); ?></small><?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <a href="dashboard.php?complete_walkin=<?php echo $wo['id']; ?>" class="btn btn-primary"
                        style="width:100%; margin-top:15px; text-align:center;">Mark Ready</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div id="tab-groups" class="tab-content" style="display:none;">
        <div class="order-card table-responsive">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="text-align:left; border-bottom: 2px solid rgba(255,255,255,0.1);">
                        <th style="padding:10px;">Group</th>
                        <th style="padding:10px;">Status</th>
                        <th style="padding:10px;">Qty</th>
                        <th style="padding:10px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activeOrderGroups as $g): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                            <td style="padding:15px; color:var(--white);">
                                <strong><?php echo e($g['group_code']); ?></strong><br><small style="color:var(--text-muted);"><?php echo e($g['guide_name']); ?></small>
                            </td>
                            <td style="padding:15px;">
                                <?php echo $g['status'] === 'OPEN' ? '<span style="color:#4CAF50">Adding</span>' : '<span style="color:#F44336">Locked</span>'; ?>
                            </td>
                            <td style="padding:15px;"><?php echo $g['total_qty']; ?></td>
                            <td style="padding:15px;"><a href="view-group.php?id=<?php echo $g['group_id']; ?>"
                                    style="color:var(--primary); font-weight:700;">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="tab-history" class="tab-content" style="display:none;">
        <div class="order-card table-responsive">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="text-align:left; border-bottom: 2px solid rgba(255,255,255,0.1);">
                        <th style="padding:10px;">Order</th>
                        <th style="padding:10px;">Time</th>
                        <th style="padding:10px;">Table</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historyWalkins as $h): ?>
                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); color:var(--white);">
                            <td style="padding:15px;">#<?php echo $h['id']; ?> - <?php echo e($h['customer_name']); ?></td>
                            <td style="padding:15px; color:var(--text-muted);"><?php echo date('H:i', strtotime($h['created_at'])); ?></td>
                            <td style="padding:15px;"><?php echo e($h['table_number']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function openTab(id, btn) {
        document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(id).style.display = 'block';
        btn.classList.add('active');
    }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>