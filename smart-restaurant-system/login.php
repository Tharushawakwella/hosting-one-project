<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// --- 1. AUTO REDIRECT (කලින් Log වී ඇත්නම් කෙලින්ම Dashboard යවන්න) ---
// මෙය දැමූ විට, දවස් 30ක් යනකම් නැවත Login වෙන්න අවශ්‍ය නෑ.
if (isset($_SESSION['guide_id'])) {
    redirect(base_url() . '/guide/dashboard.php');
}

$guideError = '';
$message = '';

// Check for success messages
if (isset($_GET['msg']) && $_GET['msg'] === 'registered') {
    $message = "Registration successful! You can now log in.";
}

// --- 2. LOGIN LOGIC ---
if (is_post()) {
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';

    if ($phone === '') {
        $guideError = 'Phone number is required.';
    } else if (strtolower($phone) === 'admin') {
        // SECRET ADMIN TRIGGER
        $_SESSION['admin_logged_in'] = true;
        redirect(base_url() . '/admin/dashboard.php');
    } else {
        if (function_exists('guide_login_by_phone')) {
            if (guide_login_by_phone($pdo, $phone, $name)) {
                redirect(base_url() . '/guide/dashboard.php');
            } else {
                $guideError = 'Unable to log in. Please check your number.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<style>
    body {
        background-color: var(--dark);
        font-family: 'Outfit', sans-serif;
    }

    .login-container {
        max-width: 450px;
        margin: 60px auto;
        padding: 0 20px;
    }

    .login-card {
        background: var(--dark-light);
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.05);
        padding: 40px 30px;
        transition: all 0.3s ease;
    }

    .login-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .login-header h1 {
        margin: 0;
        color: var(--white);
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
    }

    .login-header p {
        color: var(--text-muted);
        margin-top: 10px;
        font-size: 1.05rem;
        font-weight: 300;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--text-main);
        font-weight: 600;
        font-size: 0.9rem;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid rgba(255,255,255,0.1);
        background: rgba(255,255,255,0.05);
        border-radius: 5px;
        color: var(--white);
        font-family: monospace;
        letter-spacing: 1px;
        font-size: 1.1rem;
        transition: border-color 0.3s;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: var(--primary);
        outline: none;
        background: rgba(255,255,255,0.08);
    }
    
    .form-control::placeholder {
        color: #666;
        font-family: 'Outfit', sans-serif;
        letter-spacing: normal;
    }

    .btn-login {
        width: 100%;
        padding: 15px;
        background-color: var(--primary);
        color: var(--dark);
        border: none;
        border-radius: 5px;
        font-size: 1.1rem;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.3s;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-login:hover {
        background-color: var(--primary-light);
        color: var(--dark);
    }

    .alert {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 0.9rem;
        text-align: center;
    }

    .alert-error {
        background-color: rgba(244, 67, 54, 0.1);
        color: #ff5e5e;
        border: 1px solid rgba(244, 67, 54, 0.3);
    }

    .alert-success {
        background-color: rgba(76, 175, 80, 0.1);
        color: #4CAF50;
        border: 1px solid rgba(76, 175, 80, 0.3);
    }

    .fade-in {
        animation: fadeIn 0.5s;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="login-container">
    <div class="login-card">

        <div class="login-header">
            <h1>Guide Login</h1>
            <p>Enter your phone number to continue</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo e($message); ?></div>
        <?php endif; ?>
        <?php if ($guideError): ?>
            <div class="alert alert-error"><?php echo e($guideError); ?></div>
        <?php endif; ?>

        <div class="fade-in">
            <form method="post">
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="e.g. 07xxxxxxxx"
                        required autofocus>
                </div>

                <div class="form-group">
                    <label for="name">Your Name <small>(Optional if already registered)</small></label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Your Name">
                </div>

                <button type="submit" class="btn-login">Login / Proceed</button>
            </form>
        </div>

    </div>

    <div style="text-align:center; margin-top:20px;">
        <a href="<?php echo base_url(); ?>" style="color:var(--text-muted); text-decoration:none; transition:var(--transition);">&larr; Back to Home</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>