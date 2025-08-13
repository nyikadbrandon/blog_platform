<?php
// config/config.php (v2)
define('DB_HOST', getenv('DB_HOST') ?: 'sqlXXX.infinityfree.com'); // replace
define('DB_USER', getenv('DB_USER') ?: 'epiz_XXXXXXXX');          // replace
define('DB_PASS', getenv('DB_PASS') ?: 'your_db_password');       // replace
define('DB_NAME', getenv('DB_NAME') ?: 'epiz_XXXXXXXX_db');       // replace

define('BASE_URL', getenv('BASE_URL') ?: '/');
define('APP_NAME', 'Modern Creative Blog');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_httponly', 1);

date_default_timezone_set('UTC');

// Upload configuration
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');
define('UPLOAD_URL', rtrim(BASE_URL, '/') . '/uploads/');
define('MAX_UPLOAD_BYTES', 2 * 1024 * 1024); // 2MB
$ALLOWED_MIME = ['image/jpeg','image/png','image/webp'];
?>
