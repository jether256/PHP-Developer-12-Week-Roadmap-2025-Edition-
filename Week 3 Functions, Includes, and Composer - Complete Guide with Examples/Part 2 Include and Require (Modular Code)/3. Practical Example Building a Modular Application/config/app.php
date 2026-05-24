<?php
// App configuration
define('APP_PATH', dirname(__DIR__));
define('UPLOAD_PATH', APP_PATH . '/uploads');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Database
define('DB_CONFIG', [
    'host' => 'localhost',
    'dbname' => 'blog_db',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4'
]);

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_secure', 1); // Only if using HTTPS

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>