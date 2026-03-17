<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_guide();

$groupId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($groupId <= 0) {
    redirect('dashboard.php');
}

// 1. Ensure group belongs to this guide
$stmt = $pdo->prepare('SELECT * FROM groups WHERE id = :id AND guide_id = :gid');
$stmt->execute([
    'id' => $groupId,
    'gid' => $_SESSION['guide_id'],
]);
$group = $stmt->fetch();

if (!$group) {
    die('Group not found.');
}

if ($group['status'] !== 'OPEN') {
    die('Cannot change base menu for a locked/completed group.');
}

// 2. Handle Form Submission
$success = '';
if (is_post()) {
    $items = isset($_POST['items']) ? $_POST['items'] : [];

    // Remove existing base menu (member_id IS NULL)
    $del = $pdo->prepare('DELETE FROM orders WHERE group_id = :gid AND member_id IS NULL');
    $del->execute(['gid' => $groupId]);

    // Insert new base menu
    $ins = $pdo->prepare('INSERT INTO orders (group_id, member_id, menu_item_id, quantity, created_at) 
                          VALUES (:gid, NULL, :mid, :qty, NOW())');

    foreach ($items as $itemId => $qty) {
        $qty = (int) $qty;
        if ($qty > 0) {
            $ins->execute([
                'gid' => $groupId,
                'mid' => (int) $itemId,
                'qty' => $qty,
            ]);
        }
    }

    $success = 'Base menu updated successfully!';
}

// 3. Fetch Data for Display
$menuItems = get_menu_items($pdo);

// Fetch existing base orders to pre-fill the inputs (IMPORTANT FIX)
$stmt = $pdo->prepare("SELECT menu_item_id, quantity FROM orders WHERE group_id = :gid AND member_id IS NULL");
$stmt->execute(['gid' => $groupId]);
$existingOrders = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // [item_id => quantity]

// Group items by category
$menuByCategory = [];
foreach ($menuItems as $item) {
    $cat = $item['category'] ?: 'General';
    $menuByCategory[$cat][] = $item;
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    body {
        background-color: var(--dark);
        color: var(--text-main);
        padding-bottom: 80px;
    }

    /* Header Styling */
    .page-header {
        background: var(--dark-light);
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        margin-bottom: 30px;
        border: 1px solid rgba(255,255,255,0.05);
        border-left: 5px solid var(--primary);
    }

    .page-header h1 {
        margin: 0;
        font-size: 1.8rem;
        color: var(--white);
        font-family: 'Playfair Display', serif;
    }

    .page-header p {
        margin: 5px 0 0;
        color: var(--text-muted);
    }

    .group-badge {
        background: #1a1a1a;
        color: #d4af37;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.9rem;
        margin-left: 10px;
    }

    /* Category Styling */
    .category-section {
        margin-bottom: 40px;
    }

    .category-title {
        font-size: 1.5rem;
        color: #333;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #eee;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .category-title i {
        color: #d4af37;
    }

    /* Grid & Cards */
    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    .menu-card {
        background: var(--dark-light);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.05);
        transition: transform 0.2s;
        display: flex;
        flex-direction: column;
    }

    .menu-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .card-img {
        height: 160px;
        background-color: #f0f0f0;
        overflow: hidden;
    }

    .card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .card-body {
        padding: 15px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .card-title {
        font-weight: bold;
        font-family: 'Playfair Display', serif;
        font-size: 1.2rem;
        margin-bottom: 5px;
        color: var(--white);
    }

    .card-price {
        color: #d4af37;
        font-weight: bold;
        font-size: 0.95rem;
        margin-bottom: 15px;
    }

    /* Input Control */
    .qty-control {
        margin-top: auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(255,255,255,0.05);
        padding: 10px;
        border-radius: 8px;
    }

    .qty-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #555;
    }

    .form-input {
        width: 80px;
        padding: 8px;
        border: 1px solid rgba(255,255,255,0.1);
        background: rgba(255,255,255,0.05);
        color: var(--white);
        border-radius: 5px;
        text-align: center;
        font-size: 1.1rem;
        font-weight: bold;
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        background: rgba(255,255,255,0.1);
    }

    /* Active State (Visual feedback) */
    .menu-card.active-item {
        border-color: var(--primary);
        background-color: rgba(212, 175, 55, 0.05);
    }

    /* Sticky Footer */
    .sticky-footer {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: var(--dark-light);
        padding: 15px 30px;
        box-shadow: 0 -10px 30px rgba(0,0,0,0.5);
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 1000;
        border-top: 1px solid rgba(255,255,255,0.05);
    }

    .btn-save {
        background: #1a1a1a;
        color: #d4af37;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: bold;
        font-size: 1rem;
        cursor: pointer;
        transition: 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-save:hover {
        background: #333;
        color: #fff;
        transform: translateY(-2px);
    }

    .btn-cancel {
        color: #666;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .btn-cancel:hover {
        color: #333;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 20px;
        }

        .menu-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .card-img {
            height: 120px;
        }

        .card-body {
            padding: 10px;
        }

        .card-title {
            font-size: 1rem;
        }

        .form-input {
            width: 60px;
            padding: 5px;
        }
    }
</style>

<div class="page-header">
    <div>
        <a href="dashboard.php" style="text-decoration:none; color:#999; font-size:0.9rem;">&larr; Back to Dashboard</a>
        <h1>Manage Base Menu <span class="group-badge"><?php echo e($group['group_code']); ?></span></h1>
        <p>Set shared items (Buffet / Common Dishes) for the whole group.</p>
    </div>
</div>

<?php if ($success): ?>
    <div
        style="background:#d4edda; color:#155724; padding:15px; border-radius:8px; margin-bottom:20px; text-align:center; border:1px solid #c3e6cb;">
        ✅ <?php echo $success; ?>
    </div>
<?php endif; ?>

<form method="post" id="menuForm">

    <?php foreach ($menuByCategory as $catName => $items): ?>
        <div class="category-section">
            <h2 class="category-title" style="color:var(--white); border-bottom-color:rgba(255,255,255,0.1);"><i class="fas fa-utensils"></i> <?php echo e($catName); ?></h2>

            <div class="menu-grid">
                <?php foreach ($items as $item):
                    // Check if item is already ordered in base menu
                    $currentQty = isset($existingOrders[$item['id']]) ? $existingOrders[$item['id']] : 0;
                    $activeClass = $currentQty > 0 ? 'active-item' : '';
                    ?>
                    <div class="menu-card <?php echo $activeClass; ?>" id="card-<?php echo $item['id']; ?>">
                        <div class="card-img">
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?php echo base_url(); ?>/<?php echo e($item['image']); ?>" alt="Food">
                            <?php else: ?>
                                <img src="../assets/images/placeholder-food.jpg"
                                    style="opacity:0.3; padding:20px; background:#eee;">
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <div class="card-title"><?php echo e($item['name']); ?></div>
                            <div class="card-price">
                                <?php if (!empty($item['price_usd'])): ?>
                                    $<?php echo number_format($item['price_usd'], 2); ?>
                                <?php endif; ?>
                            </div>

                            <div class="qty-control">
                                <span class="qty-label">Qty:</span>
                                <input type="number" min="0" max="200" class="form-input"
                                    name="items[<?php echo (int) $item['id']; ?>]" value="<?php echo $currentQty; ?>"
                                    oninput="highlightCard(<?php echo $item['id']; ?>, this.value)">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <div class="sticky-footer">
        <a href="dashboard.php" class="btn-cancel">Cancel</a>
        <div>
            <span style="font-size:0.9rem; color:#666; margin-right:15px;">
                <i class="fas fa-info-circle"></i> These items will be added to everyone.
            </span>
            <button type="submit" class="btn-save">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </div>
    </div>

</form>

<script>
    // Update card appearance on quantity change (Visual Feedback)
    function highlightCard(id, value) {
        const card = document.getElementById('card-' + id);
        if (value > 0) {
            card.classList.add('active-item');
        } else {
            card.classList.remove('active-item');
        }
    }
</script>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>