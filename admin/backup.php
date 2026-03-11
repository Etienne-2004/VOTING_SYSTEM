<?php
require_once '../includes/auth.php';
requireAdmin();
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h1 class="h3 mb-4">Backup & Restore Database</h1>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0">Backup Database</h5>
                        </div>
                        <div class="card-body">
                            <p>Create a backup of the entire voting system database.</p>
                            <form method="POST" action="../includes/backup_database.php">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-download"></i> Download Backup
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card shadow">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0">Restore Database</h5>
                        </div>
                        <div class="card-body">
                            <p>Restore database from a backup file.</p>
                            <form method="POST" action="../includes/restore_database.php" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Select Backup File</label>
                                    <input type="file" name="backup_file" class="form-control" accept=".sql">
                                </div>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-upload"></i> Restore Backup
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card shadow mt-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">System Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Database Name:</strong> voting_system<br>
                            <strong>Total Tables:</strong> 6<br>
                            <strong>Last Backup:</strong> Never
                        </div>
                        <div class="col-md-6">
                            <strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?><br>
                            <strong>PHP Version:</strong> <?php echo phpversion(); ?><br>
                            <strong>MySQL Version:</strong> 
                            <?php 
                            $version = $db->query("SELECT VERSION()")->fetchColumn();
                            echo $version;
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>