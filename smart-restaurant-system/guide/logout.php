<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Clear guide session
guide_logout();

// Optionally destroy entire PHP session
session_regenerate_id(true);

// Redirect back to main login page (guide tab)
redirect(base_url() . '/login.php?type=guide');

