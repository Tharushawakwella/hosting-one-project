<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Clear admin session
admin_logout();

// Optionally regenerate session ID for safety
session_regenerate_id(true);

// Redirect back to admin login tab
redirect(base_url() . '/login.php?type=admin');

