<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'event_booking');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_URL', 'http://localhost/public');
define('UPLOADS_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB

// For security
define('SECURE_TOKEN', bin2hex(random_bytes(32)));
?>
