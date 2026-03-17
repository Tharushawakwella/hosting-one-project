<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Auto-redirect if already logged in as Admin
if (isset($_SESSION['admin_id'])) {
    redirect(base_url() . '/admin/dashboard.php');
}

$adminError = '';

if (is_post()) {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (admin_login($pdo, $username, $password)) {
        redirect(base_url() . '/admin/dashboard.php');
    } else {
        $adminError = 'Invalid admin username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chef Lady - System Access</title>
    <style>
        body {
            background-color: #1a1a1a;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #fff;
        }

        .login-card {
            background: #222;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border-top: 5px solid #d4af37;
        }

        h1 {
            color: #d4af37;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #ccc;
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            background: #333;
            border: 1px solid #444;
            border-radius: 8px;
            color: #fff;
            font-size: 1rem;
            box-sizing: border-box;
            transition: 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #d4af37;
            background: #444;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #d4af37;
            color: #1a1a1a;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.1rem;
            cursor: pointer;
            transition: 0.3s;
            text-transform: uppercase;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #b5922e;
            transform: translateY(-2px);
        }

        .alert-error {
            background-color: #3b1010;
            color: #ff6b6b;
            padding: 12px;
            border: 1px solid #732222;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #777;
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #d4af37;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <h1>Admin Portal</h1>
        <p style="color: #888; margin-bottom: 25px;">Secure backend access.</p>

        <?php if ($adminError): ?>
            <div class="alert-error">
                <?php echo htmlspecialchars($adminError); ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" placeholder="Admin username"
                    required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="••••••••"
                    required>
            </div>

            <button type="submit" class="btn-login">Login Securely</button>
        </form>

        <a href="index.php" class="back-link">&larr; Return to public site</a>
    </div>

</body>

</html>