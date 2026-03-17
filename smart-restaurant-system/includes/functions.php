<?php

require_once __DIR__ . '/db.php';

// Expire session after 30 days (Seconds: 60*60*24*30)
if (session_status() === PHP_SESSION_NONE) {
    $lifetime = 60 * 60 * 24 * 30; // 30 Days

    // Delay server-side session cleanup
    ini_set('session.gc_maxlifetime', $lifetime);

    // Set browser cookie lifetime to 30 days
    session_set_cookie_params($lifetime);

    session_start();
}

/**
 * Base URL for the whole app
 */
function base_url()
{
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';

    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $appRoot = realpath(__DIR__ . '/..'); // project root

    if ($docRoot && $appRoot && strpos($appRoot, $docRoot) === 0) {
        $relative = str_replace('\\', '/', substr($appRoot, strlen($docRoot)));
        if ($relative === false) {
            $relative = '';
        }
        $relative = $relative !== '' ? $relative : '';
        return rtrim($protocol . $host . $relative, '/');
    }

    $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
    $scriptDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    return rtrim($protocol . $host . $scriptDir, '/');
}

/**
 * Redirect helper
 */
function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

/**
 * HTML Output Escaping (Safe Output)
 */
if (!function_exists('e')) {
    function e($string)
    {
        if ($string === null) {
            return '';
        }
        return htmlspecialchars((string) $string, ENT_QUOTES, 'UTF-8');
    }
}

function is_post()
{
    $method = isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
    return $method === 'POST';
}

function generate_group_code($groupId)
{
    $year = date('Y');
    return sprintf('TR-%s-%04d', $year, $groupId);
}

function get_group_by_code($pdo, $groupCode)
{
    $stmt = $pdo->prepare('SELECT g.*, gu.name AS guide_name 
                           FROM `groups` g 
                           JOIN guides gu ON g.guide_id = gu.id 
                           WHERE g.group_code = :code');
    $stmt->execute(['code' => $groupCode]);
    return $stmt->fetch();
}

function get_menu_items($pdo, $onlyActive = true)
{
    $sql = 'SELECT * FROM menu_items';
    if ($onlyActive) {
        $sql .= ' WHERE is_active = 1';
    }
    $sql .= ' ORDER BY category ASC, name ASC';

    return $pdo->query($sql)->fetchAll();
}

/**
 * Taste preference labels
 */
function get_taste_label($taste)
{
    $labels = [
        'SPICY' => 'Spicy',
        'MILD' => 'Mild',
        'NO_SPICE' => 'No spice',
    ];
    if ($taste && isset($labels[$taste])) {
        return $labels[$taste];
    }
    return $taste ? $taste : '';
}

function get_consolidated_order($pdo, $groupId)
{
    $stmt = $pdo->prepare(
        'SELECT mi.name, mi.category, SUM(o.quantity) AS total_qty,
                COALESCE(o.taste_preference, "DEFAULT") AS taste_preference
         FROM orders o
         JOIN menu_items mi ON o.menu_item_id = mi.id
         WHERE o.group_id = :gid
         GROUP BY o.menu_item_id, COALESCE(o.taste_preference, "DEFAULT")
         ORDER BY mi.category, mi.name, taste_preference'
    );
    $stmt->execute(['gid' => $groupId]);
    return $stmt->fetchAll();
}

function ensure_group_open($group)
{
    if (!$group) {
        http_response_code(404);
        die('Group not found');
    }

    if ($group['status'] !== 'OPEN') {
        die('This group is not accepting new orders.');
    }
}

/** Parse settings for WhatsApp number */
$settings_file = __DIR__ . '/settings.json';
$settings = file_exists($settings_file) ? json_decode(file_get_contents($settings_file), true) : [];
define('RESTAURANT_WHATSAPP', isset($settings['whatsapp_number']) ? $settings['whatsapp_number'] : '94771099588');

/**
 * Build order summary message for WhatsApp
 */
function get_order_whatsapp_message($pdo, $groupId)
{
    $stmt = $pdo->prepare('SELECT g.*, gu.name AS guide_name, gu.phone AS guide_phone
                           FROM `groups` g JOIN guides gu ON g.guide_id = gu.id WHERE g.id = :id');
    $stmt->execute(['id' => $groupId]);
    $group = $stmt->fetch();
    if (!$group) {
        return '';
    }

    $lines = [
        '🍽️ *Chef Lady – New Locked Order*',
        '',
        'Group: ' . $group['group_code'],
        'Guide: ' . $group['guide_name'],
        'Arrival: ' . $group['arrival_date'] . ' ' . $group['arrival_time'],
        'People: ' . (int) $group['total_people'],
        '',
        '*Order Summary:*',
    ];

    $consolidated = get_consolidated_order($pdo, $groupId);
    if (empty($consolidated)) {
        $lines[] = "(No items ordered)";
    } else {
        foreach ($consolidated as $row) {
            $tastePref = isset($row['taste_preference']) ? $row['taste_preference'] : '';
            $taste = ($tastePref !== 'DEFAULT' && !empty($tastePref))
                ? ' (' . get_taste_label($tastePref) . ')'
                : '';
            $lines[] = '• ' . $row['name'] . ': ' . (int) $row['total_qty'] . $taste;
        }
    }

    $lines[] = '';
    $lines[] = '✅ *Order Locked & Confirmed*';

    return implode("\n", $lines);
}

/**
 * Generate a Direct WhatsApp Link (wa.me)
 */
function get_restaurant_whatsapp_link($pdo, $groupId)
{
    $message = get_order_whatsapp_message($pdo, $groupId);
    if ($message === '') {
        return '#';
    }

    // URL encode the message
    $encodedMessage = rawurlencode($message);

    return "https://api.whatsapp.com/send?phone=" . RESTAURANT_WHATSAPP . "&text=" . $encodedMessage;
}
?>