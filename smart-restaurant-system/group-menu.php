<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/functions.php';

$code = isset($_GET['code']) ? trim($_GET['code']) : '';
$group = get_group_by_code($pdo, $code);

if (!$group || $group['status'] !== 'OPEN') {
    echo '<div class="container text-center" style="padding: 100px 20px;">
            <i class="fas fa-exclamation-triangle" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
            <h2>Group Closed or Not Found</h2>
            <p class="text-muted">Please contact your guide or check the code.</p>
            <a href="enter-group.php" class="btn btn-primary mt-50">Try Again</a>
          </div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

if (is_post()) {
    $name = trim($_POST['name'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $items = $_POST['items'] ?? [];

    if ($name && !empty($items)) {
        $stmt = $pdo->prepare('INSERT INTO members (group_id, name, country) VALUES (?, ?, ?)');
        $stmt->execute([$group['id'], $name, $country]);
        $memberId = $pdo->lastInsertId();

        $ins = $pdo->prepare('INSERT INTO orders (group_id, member_id, menu_item_id, quantity, taste_preference) VALUES (?, ?, ?, ?, ?)');
        foreach ($items as $id => $qty) {
            if ($qty > 0) {
                $ins->execute([$group['id'], $memberId, $id, $qty, $_POST['taste'][$id] ?? null]);
            }
        }
        echo "<script>alert('Order placed! Enjoy your meal.'); window.location.href='index.php';</script>";
        exit;
    }
}

$menuItems = get_menu_items($pdo);
$menu_by_category = [];
foreach ($menuItems as $item) {
    $cat = $item['category'] ?: 'General';
    $menu_by_category[$cat][] = $item;
}
?>

<style>
<style>
    body {
        background: var(--dark);
        color: var(--text-main);
        padding-bottom: 100px;
    }

    .hero-mini {
        background: var(--dark-light);
        color: var(--white);
        padding: 60px 20px;
        text-align: center;
        border-bottom: 2px solid rgba(212, 175, 55, 0.3);
    }

    .card-user {
        background: var(--dark-light);
        color: var(--white);
        padding: 40px;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.05);
        box-shadow: var(--shadow);
        margin: -30px auto 40px;
        position: relative;
        z-index: 10;
        max-width: 600px;
    }

    .sticky-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: var(--dark-light);
        color: var(--white);
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.6);
        z-index: 1000;
        border-top: 1px solid rgba(255,255,255,0.05);
    }

    @media (max-width: 600px) {
        .card-user {
            margin-top: 20px;
            width: 95%;
        }

        .menu-grid {
            grid-template-columns: 1fr;
        }

        .sticky-bar {
            flex-direction: column;
            gap: 10px;
        }
    }
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number] {
        -moz-appearance: textfield;
    }
</style>

<div class="hero-mini">
    <span
        style="background: var(--primary); color: black; padding: 5px 15px; border-radius: 20px; font-weight: 700;">Group:
        <?php echo e($group['group_code']); ?></span>
    <h1 style="font-family: 'Playfair Display', serif; margin-top: 15px;">Pre-Order Your Meal</h1>
</div>

<form method="post" id="orderForm" class="container">
    <div class="card-user">
        <h3 class="mb-50" style="margin-top: 0;">Tell us who you are</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); font-weight:600; margin-bottom:8px;">Full Name *</label>
                <input type="text" name="name" required placeholder="John Doe"
                    style="width:100%; padding:12px; border:1px solid rgba(255,255,255,0.1); background:rgba(255,255,255,0.05); color:var(--white); border-radius:5px;">
            </div>
            <div>
                <label style="display:block; font-size:0.85rem; color:var(--text-muted); font-weight:600; margin-bottom:8px;">Country</label>
                <input type="text" name="country" placeholder="Australia"
                    style="width:100%; padding:12px; border:1px solid rgba(255,255,255,0.1); background:rgba(255,255,255,0.05); color:var(--white); border-radius:5px;">
            </div>
        </div>
    </div>

    <?php foreach ($menu_by_category as $cat => $items): ?>
        <h2 style="font-family: 'Playfair Display', serif; margin: 40px 0 20px;"><?php echo e($cat); ?></h2>
        <div class="menu-grid"
            style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
            <?php foreach ($items as $item): ?>
                <div class="menu-card role-card" id="card-<?php echo $item['id']; ?>" style="padding: 0; text-align: left;">
                    <div style="height: 180px; overflow: hidden;">
                        <img src="<?php echo base_url(); ?>/<?php echo e($item['image'] ?: 'assets/images/placeholder-food.jpg'); ?>"
                            style="width:100%; height:100%; object-fit:cover;">
                    </div>
                    <div style="padding: 25px;">
                        <h4 style="margin: 0 0 5px; font-family: 'Playfair Display', serif; font-size: 1.3rem; color: var(--white);"><?php echo e($item['name']); ?></h4>
                        <?php if ($item['price_lkr']): ?>
                            <p style="color: var(--primary); font-weight: 700; margin-bottom: 15px; font-size: 1.1rem;">Rs. <?php echo number_format($item['price_lkr'], 2); ?></p>
                        <?php endif; ?>
                        
                        <div class="qty-control" style="margin-top: 15px; display:flex; gap:10px; align-items:center;">
                            <button type="button" class="btn btn-outline" style="padding:5px 15px; border-color:rgba(255,255,255,0.2); color:white;" onclick="changeQty(<?php echo $item['id']; ?>, -1)">-</button>
                            <input type="number" name="items[<?php echo $item['id']; ?>]" id="qty-<?php echo $item['id']; ?>"
                                value="0" readonly
                                style="width:40px; border:none; text-align:center; font-weight:800; background:transparent; color:#ffffff; font-size:1.3rem; outline: none;">
                            <button type="button" class="btn btn-primary" style="padding:5px 15px;" onclick="changeQty(<?php echo $item['id']; ?>, 1)">+</button>
                        </div>
                        <div id="taste-<?php echo $item['id']; ?>" style="display: none; margin-top: 15px;">
                            <select name="taste[<?php echo $item['id']; ?>]"
                                style="width:100%; padding:10px; border-radius:5px; border:1px solid rgba(255,255,255,0.1); background:rgba(255,255,255,0.05); color:var(--white); font-size:0.9rem;">
                                <option value="">Select Spice Level</option>
                                <option value="SPICY">Spicy</option>
                                <option value="MILD">Mild</option>
                                <option value="NO_SPICE">No Spice</option>
                            </select>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <div class="sticky-bar">
        <span id="totalDisplay" style="font-weight: 700;">No items selected</span>
        <button type="submit" class="btn btn-primary" style="padding: 12px 40px;">Place Order <i
                class="fas fa-check"></i></button>
    </div>
</form>

<script>
    function changeQty(id, delta) {
        const input = document.getElementById('qty-' + id);
        const card = document.getElementById('card-' + id);
        const taste = document.getElementById('taste-' + id);
        let val = parseInt(input.value) + delta;
        if (val < 0) val = 0;
        input.value = val;

        if (val > 0) {
            card.style.borderColor = 'var(--primary)';
            taste.style.display = 'block';
        } else {
            card.style.borderColor = 'transparent';
            taste.style.display = 'none';
        }
        updateTotal();
    }

    function updateTotal() {
        let total = 0;
        document.querySelectorAll('input[type="number"]').forEach(i => total += parseInt(i.value));
        document.getElementById('totalDisplay').innerText = total + " Items Selected";
    }

    document.getElementById('orderForm').onsubmit = function () {
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Placing...';
    };
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>