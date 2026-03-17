<?php
require_once __DIR__ . '/functions.php';
$baseUrl = base_url();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chef Lady Restaurant – Smart Group Ordering</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/style.css?v=<?php echo time(); ?>">


</head>
<body>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo $baseUrl; ?>/index.php" class="logo">
            <i class="fas fa-utensils"></i> Chef Lady
        </a>



        <div class="header-right">
            <nav class="nav-links">
                <a href="<?php echo $baseUrl; ?>/index.php">HOME</a>
                <a href="<?php echo $baseUrl; ?>/about.php">ABOUT</a>
                <a href="<?php echo $baseUrl; ?>/contact.php">CONTACT</a>
            </nav>

            <div class="header-actions">
                <a href="<?php echo $baseUrl; ?>/enter-group.php" class="enter-btn">ENTER GROUP</a>
                <a href="<?php echo $baseUrl; ?>/login.php" class="staff-login-icon" title="Staff Login">
                    <i class="fas fa-user-circle"></i>
                </a>
            </div>
        </div>
    </div>
</header>



<main class="site-main">