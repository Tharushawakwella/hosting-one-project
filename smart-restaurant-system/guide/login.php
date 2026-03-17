<?php
// Legacy URL: redirect to unified login page
require_once __DIR__ . '/../includes/functions.php';
redirect(base_url() . '/login.php?type=guide');
