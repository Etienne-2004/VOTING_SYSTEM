<?php
require_once '../includes/auth.php';
requireAdmin();

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Get total positions
$stmt = $db->query("SELECT COUNT(*) FROM positions");
$total_positions = $stmt->fetchColumn();
$total_pages = ceil($total_positions / $limit);

// Get positions with pagination
$stmt = $db->prepare("SELECT * FROM positions ORDER BY created_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$positions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">Manage Positions</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPositionModal">
                    <i class="fas fa-plus"></i> Add Position
                </button>
            </div>

            <!-- Positions Table -->
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Positions List</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Max Candidates</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($positions as $position): ?>
                                <tr>
                                    <td><input type="checkbox" class="position-check" value="<?php echo $position['id']; ?>"></td>
                                    <td><?php echo $position['id']; ?></td>
                                    <td><?php echo htmlspecialchars($position['title']); ?></td>
                                    <td><?php echo htmlspecialchars($position['description']); ?></td>
                                    <td><?php echo $position['max_candidates']; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($position['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary edit-position" 
                                                data-id="<?php echo $position['id']; ?>"
                                                data-title="<?php echo htmlspecialchars($position['title']); ?>"
                                                data-description="<?php echo htmlspecialchars($position['description']); ?>"
                                                data-max="<?php echo $position['max_candidates']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-info view-position" 
                                                data-id="<?php echo $position['id']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-position" 
                                                data-id="<?php echo $position['id']; ?>"
                                                data-title="<?php echo htmlspecialchars($position['title']); ?>">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Bulk Actions -->
                    <div class="mt-3">
                        <button class="btn btn-outline-primary" id="editSelected">
                            <i class="fas fa-edit"></i> Edit Selected
                        </button>
                        <button class="btn btn-outline-danger" id="deleteSelected">
                            <i class="fas fa-trash"></i> Delete Selected
                        </button>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Showing <?php echo count($positions); ?> of <?php echo $total_positions; ?> positions
                        </div>
                        <nav>
                            <ul class="pagination">
                                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                                </li>
                                
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                                <?php endfor; ?>
                                
                                <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Position Modal -->
<div class="modal fade" id="addPositionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Position</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../includes/process_position.php">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label">Position Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max Candidates</label>
                        <input type="number" name="max_candidates" class="form-control" value="1" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Position</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>