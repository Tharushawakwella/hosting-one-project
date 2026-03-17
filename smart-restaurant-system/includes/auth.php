<?php

require_once __DIR__ . '/functions.php';

// Guide auth helpers

/**
 * Simple guide login using only phone number.
 * - If phone exists: log in that guide.
 * - If not: create new guide with given name + phone.
 */
function guide_login_by_phone($pdo, $phone, $name = '')
{
    // Normalize phone a bit
    $phone = preg_replace('/\s+/', '', $phone);

    // Existing guide?
    $stmt = $pdo->prepare('SELECT * FROM guides WHERE phone = :phone LIMIT 1');
    $stmt->execute(['phone' => $phone]);
    $guide = $stmt->fetch();

    if ($guide) {
        $_SESSION['guide_id'] = $guide['id'];
        $_SESSION['guide_name'] = $guide['name'];
        return true;
    }

    // New guide: must have a name
    if ($name === '') {
        return false;
    }

    $insert = $pdo->prepare(
        'INSERT INTO guides (name, phone, email, password_hash) VALUES (:name, :phone, NULL, :pw)'
    );
    // Store a dummy password hash (not used)
    $dummyHash = password_hash($phone . time(), PASSWORD_DEFAULT);
    $insert->execute([
        'name' => $name,
        'phone' => $phone,
        'pw' => $dummyHash,
    ]);

    $guideId = (int) $pdo->lastInsertId();
    $_SESSION['guide_id'] = $guideId;
    $_SESSION['guide_name'] = $name;
    return true;
}

function require_guide()
{
    if (empty($_SESSION['guide_id'])) {
        redirect(base_url() . '/login.php?type=guide');
    }
}

function guide_logout()
{
    unset($_SESSION['guide_id'], $_SESSION['guide_name']);
}

// Admin auth helpers

/**
 * Admin login with fixed credentials:
 *   username: chefladyadmin
 *   password: admincheflady
 *
 * Backed by the admins table (auto-creates row if missing).
 */
function admin_login($pdo, $username, $password)
{
    $fixedUser = 'chefladyadmin';
    $fixedPass = 'admincheflady';

    if ($username !== $fixedUser || $password !== $fixedPass) {
        return false;
    }

    // Ensure an admin row exists
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = :username LIMIT 1');
    $stmt->execute(['username' => $fixedUser]);
    $admin = $stmt->fetch();

    if (!$admin) {
        $insert = $pdo->prepare('INSERT INTO admins (username, name, password_hash) VALUES (:u, :n, :p)');
        $hash = password_hash($fixedPass, PASSWORD_DEFAULT);
        $insert->execute([
            'u' => $fixedUser,
            'n' => 'Chef Lady Admin',
            'p' => $hash,
        ]);
        $adminId = (int) $pdo->lastInsertId();
        $_SESSION['admin_id'] = $adminId;
        $_SESSION['admin_name'] = 'Chef Lady Admin';
        return true;
    }

    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_name'] = $admin['name'];
    return true;
}

function require_admin()
{
    if (empty($_SESSION['admin_id'])) {
        redirect(base_url() . '/admin-secret.php');
    }
}

function admin_logout()
{
    unset($_SESSION['admin_id'], $_SESSION['admin_name']);
}

