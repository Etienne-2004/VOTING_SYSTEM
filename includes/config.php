<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'voting_system');

// Site configuration
define('SITE_NAME', 'IPRC Karongi Voting System');
define('SITE_URL', 'http://localhost/voting_system');

// File upload configuration
define('MAX_FILE_SIZE', 50 * 1024); // 50KB
define('ALLOWED_TYPES', ['image/jpeg', 'image/jpg']);

// Auto-logout after 10 minutes of inactivity
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > 600)) {
    session_unset();
    session_destroy();
    header("Location: " . SITE_URL . "/index.php");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();
?>