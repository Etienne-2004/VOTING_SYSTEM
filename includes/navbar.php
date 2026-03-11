<?php
// Ensure config and auth functions are available
if (!defined('SITE_URL')) {
    require_once 'config.php';
}

// Include auth functions if not already included
if (!function_exists('isLoggedIn')) {
    require_once 'auth.php';
}
?>

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo SITE_URL; ?>/index.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                
                <?php if(isLoggedIn()): ?>
                    <?php if(isAdmin()): ?>
                        <!-- Admin Navigation -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/manage_positions.php">
                                <i class="fas fa-briefcase"></i> Positions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/manage_candidates.php">
                                <i class="fas fa-users"></i> Candidates
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/manage_voters.php">
                                <i class="fas fa-user-friends"></i> Voters
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/results.php">
                                <i class="fas fa-chart-bar"></i> Results
                            </a>
                        </li>
                    <?php else: ?>
                        <!-- Voter Navigation -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/voter/dashboard.php">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/voter/vote.php">
                                <i class="fas fa-vote-yea"></i> Vote Now
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo SITE_URL; ?>/voter/results.php">
                                <i class="fas fa-poll"></i> Results
                            </a>
                        </li>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- Public Navigation -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/voter/register.php">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
            
            <!-- Right Side Navigation -->
            <ul class="navbar-nav">
                <?php if(isLoggedIn()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <?php 
                            $profile_pic = isset($_SESSION['profile_picture']) && !empty($_SESSION['profile_picture']) 
                                ? $_SESSION['profile_picture'] 
                                : SITE_URL . '/assets/images/default-avatar.png';
                            ?>
                            <img src="<?php echo $profile_pic; ?>" 
                                 alt="Profile" class="rounded-circle" width="32" height="32" 
                                 onerror="this.src='<?php echo SITE_URL; ?>/assets/images/default-avatar.png'">
                            <?php echo htmlspecialchars($_SESSION['firstname'] ?? 'User'); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item" href="<?php echo isAdmin() ? SITE_URL . '/admin/profile.php' : SITE_URL . '/voter/profile.php'; ?>">
                                    <i class="fas fa-user me-2"></i> Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?php echo isAdmin() ? SITE_URL . '/admin/change-password.php' : SITE_URL . '/voter/change-password.php'; ?>">
                                    <i class="fas fa-key me-2"></i> Change Password
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?php echo SITE_URL; ?>/includes/logout.php" 
                                   onclick="return confirm('Are you sure you want to logout?')">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/voter/login.php">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/admin/login.php">
                            <i class="fas fa-lock"></i> Admin Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>