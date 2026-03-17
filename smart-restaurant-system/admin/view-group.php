<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$groupId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($groupId <= 0) {
    redirect('dashboard.php');
}

// 1. Load group details with guide info
$stmt = $pdo->prepare(
    'SELECT g.*, gu.name AS guide_name, gu.phone AS guide_phone
     FROM groups g
     JOIN guides gu ON g.guide_id = gu.id
     WHERE g.id = :id
     LIMIT 1'
);
$stmt->execute(['id' => $groupId]);
$group = $stmt->fetch();

if (!$group) {
    redirect('dashboard.php');
}

// 2. Per-member orders (with taste preference)
$stmt = $pdo->prepare(
    'SELECT 
         m.id   AS member_id,
         m.name AS member_name,
         m.country,
         mi.name AS item_name,
         SUM(o.quantity) AS qty,
         o.taste_preference
     FROM members m
     JOIN orders o ON o.member_id = m.id
     JOIN menu_items mi ON o.menu_item_id = mi.id
     WHERE o.group_id = :gid
     GROUP BY m.id, mi.id, o.taste_preference
     ORDER BY m.id, mi.name'
);
$stmt->execute(['gid' => $groupId]);
$rows = $stmt->fetchAll();

$members = [];
foreach ($rows as $row) {
    $mid = (int) $row['member_id'];
    if (!isset($members[$mid])) {
        $members[$mid] = [
            'name' => $row['member_name'],
            'country' => $row['country'],
            'items' => [],
        ];
    }
    $members[$mid]['items'][] = [
        'name' => $row['item_name'],
        'qty' => (int) $row['qty'],
        'taste' => isset($row['taste_preference']) ? $row['taste_preference'] : null,
    ];
}

// 3. Base menu (orders with member_id IS NULL)
$stmt = $pdo->prepare(
    'SELECT mi.name, SUM(o.quantity) AS qty
     FROM orders o
     JOIN menu_items mi ON o.menu_item_id = mi.id
     WHERE o.group_id = :gid AND o.member_id IS NULL
     GROUP BY o.menu_item_id
     ORDER BY mi.name'
);
$stmt->execute(['gid' => $groupId]);
$baseMenu = $stmt->fetchAll();

// 4. Consolidated order + WhatsApp link for restaurant
$consolidated = get_consolidated_order($pdo, $groupId);
$whatsappLink = get_restaurant_whatsapp_link($pdo, $groupId);

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    body {
        background: var(--dark);
        color: var(--text-main);
    }
    
    .dash-container {
        max-width: 1200px;
        margin: 100px auto 50px;
        padding: 0 20px;
    }

    .group-header-box {
        background: var(--dark-light);
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        margin-bottom: 30px;
        border: 1px solid rgba(255,255,255,0.05);
        border-left: 4px solid #d4af37;
    }

    .group-header-box h1 {
        margin: 0 0 5px;
        font-size: 1.6rem;
    }

    .badge-code {
        display: inline-block;
        background: var(--dark-bg-light);
        color: #d4af37;
        padding: 4px 10px;
        border-radius: 20px;
        font-family: monospace;
        font-size: 0.9rem;
        margin-right: 10px;
    }

    .whatsapp-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #25D366;
        color: #fff;
        padding: 8px 16px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .whatsapp-btn:hover {
        background: #128C7E;
        color: #fff;
    }

    .two-cols {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }

    @media (max-width: 900px) {
        .two-cols {
            grid-template-columns: 1fr;
        }
    }

    .card-box {
        background: var(--dark-light);
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.05);
    }

    .member-block {
        border-bottom: 1px solid rgba(255,255,255,0.05);
        padding: 10px 0;
    }

    .member-block:last-child {
        border-bottom: none;
    }

    .member-name {
        font-weight: 600;
    }

    .item-line {
        font-size: 0.9rem;
        color: var(--text-muted);
    }

    .table-container table {
        width: 100%;
        border-collapse: collapse;
    }

    .table-container th {
        text-align: left;
        padding: 15px;
        color: var(--text-muted);
        font-family: 'Playfair Display', serif;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .table-container td {
        padding: 15px;
        color: var(--white);
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    table.simple {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    table.simple th,
    table.simple td {
        padding: 8px 6px;
        border-bottom: 1px solid #f0f0f0;
        text-align: left;
    }
</style>

<div class="group-header-box">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <div>
            <span class="badge-code"><?php echo e($group['group_code']); ?></span>
            <strong><?php echo e($group['arrival_date']); ?> @ <?php echo e($group['arrival_time']); ?></strong><br>
            Guide: <?php echo e($group['guide_name']); ?>
            <?php if (!empty($group['guide_phone'])): ?>
                (<?php echo e($group['guide_phone']); ?>)
            <?php endif; ?>
            <br>
            Pax: <?php echo (int) $group['total_people']; ?> | Status: <?php echo e($group['status']); ?>
        </div>
        <div>
            <?php if ($whatsappLink && $whatsappLink !== '#'): ?>
                <a href="<?php echo e($whatsappLink); ?>" target="_blank" class="whatsapp-btn">
                    <i class="fab fa-whatsapp"></i> Send Locked Order to Kitchen
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="two-cols">
    <div class="card-box">
        <h2>Individual Orders</h2>
        <?php if (empty($members)): ?>
            <p style="color:#777;">No individual orders have been placed yet for this group.</p>
        <?php else: ?>
            <?php foreach ($members as $m): ?>
                <div class="member-block">
                    <div class="member-name">
                        <?php echo e($m['name']); ?>
                        <?php if (!empty($m['country'])): ?>
                            <span style="color:#777;">(<?php echo e($m['country']); ?>)</span>
                        <?php endif; ?>
                    </div>
                    <?php foreach ($m['items'] as $it): ?>
                        <div class="item-line">
                            • <?php echo e($it['name']); ?> × <?php echo (int) $it['qty']; ?>
                            <?php if (!empty($it['taste'])): ?>
                                <span style="color:#888; font-size:0.9em;">(<?php echo e(get_taste_label($it['taste'])); ?>)</span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="card-box">
        <h2>Consolidated Summary</h2>
        <?php if (empty($consolidated)): ?>
            <p style="color:#777;">No items in this group yet.</p>
        <?php else: ?>
            <table class="simple">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th style="width:70px;">Qty</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($consolidated as $row): ?>
                        <tr>
                            <td><?php echo e($row['name']); ?>
                                <?php if (!empty($row['taste_preference']) && $row['taste_preference'] !== 'DEFAULT'): ?>
                                    <span
                                        style="color:#888; font-size:0.9em;">(<?php echo e(get_taste_label($row['taste_preference'])); ?>)</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo (int) $row['total_qty']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if (!empty($baseMenu)): ?>
            <hr style="margin:15px 0;">
            <h3 style="margin-top:0;">Base Menu (Guide Set)</h3>
            <ul style="padding-left:18px; margin:0;">
                <?php foreach ($baseMenu as $bm): ?>
                    <li><?php echo e($bm['name']); ?> × <?php echo (int) $bm['qty']; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>