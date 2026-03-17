<?php
require_once __DIR__ . '/includes/functions.php';
// Menu hidden from public. Redirect to group entry.
redirect('enter-group.php');
require_once __DIR__ . '/includes/header.php';

$items = get_menu_items($pdo, true);
$menu_by_category = [];
foreach ($items as $item) {
    $category = !empty($item['category']) ? $item['category'] : 'General';
    $menu_by_category[$category][] = $item;
}
?>

<style>
    body {
        background: var(--dark);
        padding-bottom: 100px;
    }

    .category-nav-wrapper {
        position: sticky;
        top: 70px;
        z-index: 100;
        background: rgba(10, 10, 10, 0.85);
        backdrop-filter: blur(15px);
        padding: 15px 0;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .category-nav {
        display: flex;
        overflow-x: auto;
        gap: 15px;
        padding: 0 20px;
        scrollbar-width: none;
    }

    .category-nav::-webkit-scrollbar {
        display: none;
    }

    .cat-link {
        text-decoration: none;
        color: var(--text-muted);
        font-weight: 600;
        font-size: 0.9rem;
        padding: 10px 20px;
        white-space: nowrap;
        border-radius: 5px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        transition: var(--transition);
    }

    .cat-link.active {
        background: var(--primary);
        color: var(--dark);
    }

    .menu-container {
        padding: 20px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .category-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        margin: 40px 0 30px;
        color: var(--white);
        border-bottom: 2px solid rgba(212, 175, 55, 0.3);
        display: inline-block;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
    }

    .menu-card {
        background: var(--dark-light);
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.05);
        box-shadow: var(--shadow);
        transition: var(--transition);
        display: flex;
        flex-direction: column;
    }

    .menu-card:hover {
        transform: translateY(-5px);
    }

    .card-image {
        height: 180px;
        overflow: hidden;
    }

    .card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .card-content {
        padding: 20px;
        text-align: center;
        flex-grow: 1;
    }

    .card-title {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 10px;
    }

    .price {
        color: var(--primary);
        font-weight: 800;
        font-size: 1.2rem;
    }

    .btn-add {
        background: var(--dark);
        color: var(--primary);
        border: none;
        padding: 12px 30px;
        border-radius: 4px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        width: 100%;
        transition: var(--transition);
    }

    .qty-control {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 5px;
        padding: 5px;
        width: 100%;
    }

    .qty-btn {
        background: var(--dark);
        color: white;
        border: none;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
        font-weight: bold;
    }

    .order-bar {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        width: 90%;
        max-width: 500px;
        background: var(--dark);
        color: var(--primary);
        padding: 15px 30px;
        border-radius: 50px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        z-index: 1000;
        cursor: pointer;
        border: none;
        font-size: 1.1rem;
    }

    @media (max-width: 600px) {
        .menu-grid {
            grid-template-columns: 1fr;
        }

        .category-nav-wrapper {
            top: 60px;
        }
    }
</style>

<form id="orderForm" action="process_order.php" method="POST">
    <div class="category-nav-wrapper">
        <div class="category-nav">
            <?php foreach ($menu_by_category as $catName => $items): ?>
                <a href="#cat-<?php echo md5($catName); ?>" class="cat-link"><?php echo e($catName); ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="menu-container">
        <?php foreach ($menu_by_category as $categoryName => $categoryItems): ?>
            <div id="cat-<?php echo md5($categoryName); ?>">
                <h2 class="category-title"><?php echo e($categoryName); ?></h2>
                <div class="menu-grid">
                    <?php foreach ($categoryItems as $item): ?>
                        <div class="menu-card">
                            <div class="card-image">
                                <img
                                    src="<?php echo !empty($item['image']) ? base_url() . '/' . e($item['image']) : 'assets/images/placeholder-food.jpg'; ?>">
                            </div>
                            <div class="card-content">
                                <div class="card-title"><?php echo e($item['name']); ?></div>
                                <div class="price">Rs. <?php echo number_format($item['price_lkr'], 2); ?></div>
                                <div class="action-area mt-50" id="action-<?php echo $item['id']; ?>" style="margin-top: 15px;">
                                    <button type="button" class="btn-add"
                                        onclick="addItem(<?php echo $item['id']; ?>, '<?php echo e(strtolower($categoryName)); ?>')">Add
                                        to Order</button>
                                </div>
                            </div>
                            <div id="options-<?php echo $item['id']; ?>" style="padding: 0 20px 20px; display: none;"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <button type="button" id="confirmBtn" class="order-bar" style="display: none;">
        <span id="itemCount">0 Items</span>
        <span style="font-weight: 700;">Place Order <i class="fas fa-chevron-right"></i></span>
    </button>

    <div id="orderModal"
        style="display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:2000; align-items:center; justify-content:center; backdrop-filter: blur(8px);">
        <div
            style="background: var(--dark-light); color: var(--text-main); padding: 40px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); width: 90%; max-width: 400px; position: relative; box-shadow: 0 20px 50px rgba(0,0,0,0.8);">
            <span style="position: absolute; top: 15px; right: 20px; font-size: 1.5rem; cursor: pointer; color: var(--text-muted);"
                onclick="toggleModal(false)">&times;</span>
            <h2 class="text-center mb-50" style="margin-top: 0; font-family: 'Playfair Display', serif; color: var(--white);">Finalize Order
            </h2>
            <div class="mb-50" style="margin-bottom: 20px;">
                <label style="display:block; margin-bottom: 5px; font-weight: 600;">Your Name</label>
                <input type="text" name="customer_name"
                    style="width:100%; padding:15px; border-radius:5px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color:white;" placeholder="John Doe"
                    required>
            </div>
            <div class="mb-50" style="margin-bottom: 30px;">
                <label style="display:block; margin-bottom: 5px; font-weight: 600;">Table Number</label>
                <input type="number" name="table_number"
                    style="width:100%; padding:15px; border-radius:5px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color:white;" placeholder="5"
                    required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem;">Send to
                Kitchen</button>
        </div>
    </div>
</form>

<script>
    function addItem(id, category) {
        const area = document.getElementById('action-' + id);
        area.innerHTML = `
            <div class="qty-control">
                <button type="button" class="qty-btn" onclick="updateQty(${id}, -1, '${category}')">-</button>
                <input type="number" name="items[${id}][qty]" id="qty-${id}" value="1" readonly style="width:40px; border:none; text-align:center; font-weight:700; background:transparent; color:white;">
                <button type="button" class="qty-btn" onclick="updateQty(${id}, 1, '${category}')">+</button>
            </div>`;
        renderOptions(id, category);
        calculateTotal();
    }

    function updateQty(id, delta, category) {
        const input = document.getElementById('qty-' + id);
        let val = parseInt(input.value) + delta;
        if (val <= 0) {
            document.getElementById('action-' + id).innerHTML = `<button type="button" class="btn-add" onclick="addItem(${id}, '${category}')">Add to Order</button>`;
            document.getElementById('options-' + id).style.display = 'none';
        } else {
            input.value = val;
        }
        calculateTotal();
    }

    function renderOptions(id, category) {
        const container = document.getElementById('options-' + id);
        let html = '';
        if (!category.includes('beverage') && !category.includes('juice')) {
            html += `<div style="margin-top:10px;"><label style="font-size:0.8rem; font-weight:600;">Preference</label>
            <select name="items[${id}][options][]" style="width:100%; padding:12px; border-radius:5px; border:1px solid rgba(255,255,255,0.1); background:rgba(255,255,255,0.05); color:white;">
                <option value="Standard" style="background:#1a1a1a;">Standard</option>
                <option value="Spicy" style="background:#1a1a1a;">Spicy</option>
                <option value="No Spice" style="background:#1a1a1a;">No Spice</option>
            </select></div>`;
        }
        if (html) {
            container.innerHTML = html;
            container.style.display = 'block';
        }
    }

    function calculateTotal() {
        let count = 0;
        document.querySelectorAll('input[type="number"]').forEach(i => count += parseInt(i.value));
        document.getElementById('itemCount').innerText = count + " Items";
        document.getElementById('confirmBtn').style.display = count > 0 ? 'flex' : 'none';
    }

    function toggleModal(show) {
        document.getElementById('orderModal').style.display = show ? 'flex' : 'none';
    }

    document.getElementById('confirmBtn').onclick = () => toggleModal(true);

    document.getElementById('orderForm').onsubmit = function () {
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    };
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>