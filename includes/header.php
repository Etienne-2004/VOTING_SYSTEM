<?php
// Start session and include config if not already done
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include config file
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="<?php echo SITE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Announcement Bar -->
    <div class="announcement-bar bg-primary text-white text-center py-2">
        <div class="container">
            <marquee behavior="scroll" direction="left">
                🗳️ Welcome to IPRC Karongi Automated Voting System - Student Union Elections 2024
            </marquee>
        </div>
    </div>

    <!-- Header -->
    <header class="bg-dark text-white py-3">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-vote-yea"></i> 
                        <?php echo SITE_NAME; ?>
                    </h1>
                    <small class="text-muted">Student Union Elections</small>
                </div>
                <div class="col-md-6 text-end">
                    <?php if(isset($_SESSION['user_type']) && isset($_SESSION['firstname'])): ?>
                        <div class="d-flex align-items-center justify-content-end">
                            <span class="me-3">
                                <i class="fas fa-user me-1"></i> 
                                Welcome, <?php echo htmlspecialchars($_SESSION['firstname']); ?>
                            </span>
                            <?php if(isset($_SESSION['user_type'])): ?>
                                <span class="badge bg-info">
                                    <?php echo ucfirst($_SESSION['user_type']); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <?php 
    // Include navbar based on user type and location
    $navbar_file = 'navbar.php';
    if (file_exists($navbar_file)) {
        include $navbar_file;
    } else if (file_exists('../includes/navbar.php')) {
        include '../includes/navbar.php';
    } else {
        // Fallback basic navigation
        echo '<nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container">
                    <a class="navbar-brand" href="'.SITE_URL.'">Home</a>
                </div>
              </nav>';
    }
    ?>

    <main class="container-fluid py-4">