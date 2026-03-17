<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

function upload_menu_image(string $fieldName = 'image'): ?string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK)
        return null;
    $uploadDir = __DIR__ . '/../assets/uploads/menu/';
    if (!is_dir($uploadDir))
        mkdir($uploadDir, 0777, true);
    $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
        return null;
    $name = uniqid('menu_', true) . '.' . $ext;
    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $uploadDir . $name))
        return null;
    return 'assets/uploads/menu/' . $name;
}

if (is_post()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'create' || $action === 'update') {
        $name = trim($_POST['name'] ?? '');
        $cat = trim($_POST['category'] ?? '');
        $price = (float) ($_POST['price_lkr'] ?? 0);
        $img = upload_menu_image();

        if ($action === 'create' && $name) {
            $stmt = $pdo->prepare('INSERT INTO menu_items (name, category, price_lkr, image, is_active) VALUES (?, ?, ?, ?, 1)');
            $stmt->execute([$name, $cat, $price, $img]);
            $_SESSION['flash_success'] = "Item added successfully.";
        } elseif ($action === 'update') {
            $id = (int) $_POST['id'];
            if (!$img) {
                $st = $pdo->prepare('SELECT image FROM menu_items WHERE id = ?');
                $st->execute([$id]);
                $img = $st->fetchColumn();
            }
            $stmt = $pdo->prepare('UPDATE menu_items SET name=?, category=?, price_lkr=?, image=? WHERE id=?');
            $stmt->execute([$name, $cat, $price, $img, $id]);
            $_SESSION['flash_success'] = "Item updated successfully.";
        }
        header('Location: manage-menu.php');
        exit;
    }
}

$flash_msg = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);

if (isset($_GET['toggle'])) {
    $pdo->prepare('UPDATE menu_items SET is_active = 1 - is_active WHERE id = ?')->execute([(int) $_GET['toggle']]);
    header('Location: manage-menu.php');
    exit;
}

$items = get_menu_items($pdo, false);
$edit = null;
if (isset($_GET['edit'])) {
    foreach ($items as $it)
        if ($it['id'] == $_GET['edit']) {
            $edit = $it;
            break;
        }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="dash-container">
    <div class="dash-header">
        <h1>Menu Management</h1>
        <a href="dashboard.php" class="btn btn-outline" style="color:var(--dark); border-color:var(--dark);">Back</a>
    </div>

    <?php if ($flash_msg): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i>
            <?php echo e($flash_msg); ?>
        </div>
    <?php endif; ?>

    <div class="stat-card" style="margin-bottom: 40px;">
        <h3 style="margin-top:0;"><?php echo $edit ? 'Edit Item' : 'Add New Item'; ?></h3>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?php echo $edit ? 'update' : 'create'; ?>">
            <?php if ($edit): ?><input type="hidden" name="id" value="<?php echo $edit['id']; ?>"><?php endif; ?>

            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:20px;">
                <div><label>Name</label><input type="text" name="name" class="btn btn-outline"
                        style="width:100%; color:var(--dark); text-align:left; border-radius:10px;" required
                        value="<?php echo $edit['name'] ?? ''; ?>"></div>
                <div><label>Category</label><input type="text" name="category" class="btn btn-outline"
                        style="width:100%; color:var(--dark); text-align:left; border-radius:10px;"
                        value="<?php echo $edit['category'] ?? ''; ?>"></div>
                <div><label>Price (LKR)</label><input type="number" step="0.01" name="price_lkr" class="btn btn-outline"
                        style="width:100%; color:var(--dark); text-align:left; border-radius:10px;" required
                        value="<?php echo $edit['price_lkr'] ?? ''; ?>"></div>
                <div><label>Image</label><input type="file" name="image" style="font-size:0.8rem;"></div>
            </div>
            <button type="submit"
                class="btn btn-primary mt-50"><?php echo $edit ? 'Save Changes' : 'Add Item'; ?></button>
        </form>
    </div>

    <div class="stat-card table-responsive">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="text-align:left; border-bottom:2px solid #eee;">
                    <th style="padding:10px;">Item</th>
                    <th>Cat</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $it): ?>
                    <tr style="border-bottom:1px solid #f9f9f9;">
                        <td style="padding:10px; display:flex; align-items:center; gap:10px;">
                            <img src="<?php echo base_url(); ?>/<?php echo $it['image'] ?: 'assets/images/placeholder-food.jpg'; ?>"
                                style="width:40px; height:40px; border-radius:5px; object-fit:cover;">
                            <span><?php echo e($it['name']); ?></span>
                        </td>
                        <td><?php echo e($it['category']); ?></td>
                        <td>Rs.<?php echo number_format($it['price_lkr'], 2); ?></td>
                        <td>
                            <a href="?edit=<?php echo $it['id']; ?>" style="color:var(--primary);"><i
                                    class="fas fa-edit"></i></a>
                            <a href="?toggle=<?php echo $it['id']; ?>"
                                style="color:<?php echo $it['is_active'] ? 'green' : 'red'; ?>; margin-left:10px;"><i
                                    class="fas fa-power-off"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>