<?php
// Legacy URL: redirect to unified login page
require_once __DIR__ . '/../includes/functions.php';

// If someone somehow reaches here, send them to the main login page where they can use the secret "admin" trigger.
redirect(base_url() . '/login.php?type=admin');
?>