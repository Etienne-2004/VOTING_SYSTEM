<?php
// Ensure SITE_URL is defined
if (!defined('SITE_URL')) {
    require_once 'config.php';
}
?>

    </main> <!-- Close main container from header -->

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <!-- College Information -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-university"></i> IPRC Karongi
                    </h5>
                    <p class="mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Integrated Polytechnic Regional College<br>
                        Karongi, Western Province, Rwanda
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-envelope me-2"></i>
                        info@iprckarongi.ac.rw
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-phone me-2"></i>
                        +250 788 123 456
                    </p>
                </div>

                <!-- Quick Links -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-primary mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/index.php" class="text-light text-decoration-none">
                                <i class="fas fa-home me-2"></i> Home
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/voter/login.php" class="text-light text-decoration-none">
                                <i class="fas fa-sign-in-alt me-2"></i> Voter Login
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/admin/login.php" class="text-light text-decoration-none">
                                <i class="fas fa-lock me-2"></i> Admin Login
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="<?php echo SITE_URL; ?>/voter/register.php" class="text-light text-decoration-none">
                                <i class="fas fa-user-plus me-2"></i> Voter Registration
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- System Information -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-primary mb-3">Voting System</h5>
                    <p class="mb-3">
                        IPRC Karongi Student Union Election Voting System. 
                        Secure, transparent, and efficient digital voting platform.
                    </p>
                    <div class="d-flex">
                        <a href="#" class="text-light me-3">
                            <i class="fab fa-facebook fa-lg"></i>
                        </a>
                        <a href="#" class="text-light me-3">
                            <i class="fab fa-twitter fa-lg"></i>
                        </a>
                        <a href="#" class="text-light">
                            <i class="fab fa-linkedin fa-lg"></i>
                        </a>
                    </div>
                </div>
            </div>

            <hr class="bg-light my-4">

            <!-- Copyright -->
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">
                        &copy; <?php echo date('Y'); ?> IPRC Karongi Voting System. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">
                        Developed with <i class="fas fa-heart text-danger"></i> for Student Union Elections
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="<?php echo SITE_URL; ?>/assets/js/script.js"></script>

    <!-- Session Messages -->
    <?php if(isset($_SESSION['success'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                alert('Success: <?php echo addslashes($_SESSION['success']); ?>');
            });
        </script>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                alert('Error: <?php echo addslashes($_SESSION['error']); ?>');
            });
        </script>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

</body>
</html>