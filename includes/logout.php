<?php
session_start();

// Include config to get SITE_URL
require_once 'config.php';

// Store the user type before destroying session
$user_type = $_SESSION['user_type'] ?? '';

// Destroy all session data
session_unset();
session_destroy();

// Redirect based on user type
if ($user_type == 'admin') {
    header("Location: " . SITE_URL . "/admin/login.php");
} else {
    header("Location: " . SITE_URL . "/voter/login.php");
}
exit;
?>