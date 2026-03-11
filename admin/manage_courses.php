<?php
require_once '../includes/auth.php';
requireAdmin();
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h1 class="h3 mb-4">Manage Courses</h1>
            
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Courses Management</h5>
                </div>
                <div class="card-body">
                    <p>Course management functionality will be implemented here.</p>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> This section allows you to manage available courses for voter registration.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>