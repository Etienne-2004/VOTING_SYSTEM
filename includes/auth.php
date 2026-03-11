<?php
require_once 'config.php';
require_once 'database.php';
require_once 'functions.php';

// Check if user is logged in
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['error'] = "Please login to access this page";
        header("Location: " . SITE_URL . "/voter/login.php");
        exit;
    }
}

// Check if user is admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        $_SESSION['error'] = "Access denied. Admin privileges required.";
        header("Location: " . SITE_URL . "/index.php");
        exit;
    }
}

// Check if user is voter
function requireVoter() {
    requireLogin();
    if (!isVoter()) {
        $_SESSION['error'] = "Access denied. Voter privileges required.";
        header("Location: " . SITE_URL . "/index.php");
        exit;
    }
}

// Login function
function loginUser($username, $password, $userType) {
    global $db;
    
    $table = ($userType == 'admin') ? 'admins' : 'voters';
    $username_field = ($userType == 'admin') ? 'username' : 'id_number';
    
    $stmt = $db->prepare("SELECT * FROM $table WHERE $username_field = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = $userType;
        $_SESSION['firstname'] = $user['firstname'];
        $_SESSION['lastname'] = $user['lastname'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['profile_picture'] = $user['profile_picture'] ?? SITE_URL . '/assets/images/default.png';
        
        // Update last login for admins
        if ($userType == 'admin') {
            $updateStmt = $db->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
            $updateStmt->execute([$user['id']]);
        }
        
        return true;
    }
    
    return false;
}
?>