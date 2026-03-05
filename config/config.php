<?php

// Base URL configuration
define('BASE_URL', 'http://localhost/edp-orain/');

// File upload paths
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('PFP_PATH', __DIR__ . '/../PFP/');

// Create directories if they don't exist
if (!is_dir(UPLOAD_PATH)) {
    mkdir(UPLOAD_PATH, 0777, true);
}
if (!is_dir(PFP_PATH)) {
    mkdir(PFP_PATH, 0777, true);
}

// Email configuration
define('SMTP_HOST', 'ssl://smtp.gmail.com');
define('SMTP_PORT', 465);
define('SMTP_USER', 'orainlawrence18@gmail.com');
define('SMTP_PASS', 'xybnntepdpjzmoev');

// Include database connection
require_once __DIR__ . '/database.php';
?>