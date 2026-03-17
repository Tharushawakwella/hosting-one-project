<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

require_admin();

$settings_file = __DIR__ . '/../includes/settings.json';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $wa_number = isset($_POST['whatsapp_number']) ? trim($_POST['whatsapp_number']) : '';

    if ($wa_number !== '') {
        $settings = file_exists($settings_file) ? json_decode(file_get_contents($settings_file), true) : [];
        if (!is_array($settings))
            $settings = [];

        $settings['whatsapp_number'] = $wa_number;

        if (file_put_contents($settings_file, json_encode($settings, JSON_PRETTY_PRINT))) {
            $_SESSION['flash_success'] = "WhatsApp Number updated successfully!";
        } else {
            $_SESSION['flash_error'] = "Failed to save settings. Check file permissions.";
        }
    } else {
        $_SESSION['flash_error'] = "WhatsApp number cannot be empty.";
    }
    header('Location: settings.php');
    exit;
}

$success = $_SESSION['flash_success'] ?? '';
$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$current_settings = file_exists($settings_file) ? json_decode(file_get_contents($settings_file), true) : [];
$current_wa = isset($current_settings['whatsapp_number']) ? $current_settings['whatsapp_number'] : '94771099588';

require_once __DIR__ . '/../includes/header.php';
?>

<div
    style="max-width: 600px; margin: 120px auto 50px; padding: 40px 30px; background: var(--dark-light); border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); border: 1px solid rgba(255,255,255,0.05);">
    <h2 style="margin-top: 0; margin-bottom: 20px; color: var(--white); font-family: 'Playfair Display', serif;"><i class="fab fa-whatsapp" style="color: #25D366;"></i> WhatsApp
        Settings</h2>

    <p style="color: var(--text-muted); margin-bottom: 25px; font-size: 0.95rem; line-height: 1.6;">Update the number where all WhatsApp order
        notifications and locks are sent to. Format: <strong style="color:var(--white);">947XXXXXXX</strong> (Sri Lanka Code + Number without
        leading zero).</p>

    <?php if ($success): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <i class="fas fa-check-circle"></i>
            <?php echo e($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <i class="fas fa-exclamation-triangle"></i>
            <?php echo e($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-main); font-size:0.95rem;">Restaurant WhatsApp
            Number</label>
        <input type="text" name="whatsapp_number" class="form-control" value="<?php echo e($current_wa); ?>"
            placeholder="e.g. 94771099588" required
            style="width: 100%; padding: 12px 15px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: var(--white); border-radius: 5px; margin-bottom: 25px; font-size: 1.1rem; box-sizing: border-box; font-family: monospace; letter-spacing: 1px;">

        <div style="display: flex; gap: 15px;">
            <button type="submit"
                style="background: #25D366; color: var(--dark); border: none; padding: 12px 25px; border-radius: 5px; font-weight: bold; cursor: pointer; transition: 0.3s; display:flex; gap:8px; align-items:center;">Save
                Settings <i class="fas fa-save"></i></button>
            <a href="dashboard.php"
                style="background: rgba(255,255,255,0.1); color: var(--white); text-decoration: none; padding: 12px 25px; border-radius: 5px; font-weight: bold; display: flex; align-items: center; justify-content: center;">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>