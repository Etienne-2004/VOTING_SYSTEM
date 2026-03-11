<?php
require_once '../includes/auth.php';
requireAdmin();

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Get total voters
$stmt = $db->query("SELECT COUNT(*) FROM voters");
$total_voters = $stmt->fetchColumn();
$total_pages = ceil($total_voters / $limit);

// Get voters with pagination
$stmt = $db->prepare("SELECT * FROM voters ORDER BY registered_at DESC LIMIT ? OFFSET ?");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$voters = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">Manage Voters</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVoterModal">
                    <i class="fas fa-plus"></i> Add Voter
                </button>
            </div>

            <!-- Voters Table -->
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Voters List</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
                                    <th>ID Number</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Course</th>
                                    <th>Voted</th>
                                    <th>Registered</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($voters as $voter): ?>
                                <tr>
                                    <td><input type="checkbox" class="voter-check" value="<?php echo $voter['id']; ?>"></td>
                                    <td><?php echo htmlspecialchars($voter['id_number']); ?></td>
                                    <td><?php echo htmlspecialchars($voter['firstname'] . ' ' . $voter['lastname']); ?></td>
                                    <td><?php echo htmlspecialchars($voter['email']); ?></td>
                                    <td><?php echo htmlspecialchars($voter['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($voter['course']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $voter['has_voted'] == '1' ? 'bg-success' : 'bg-warning'; ?>">
                                            <?php echo $voter['has_voted'] == '1' ? 'Yes' : 'No'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($voter['registered_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary edit-voter" 
                                                data-id="<?php echo $voter['id']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-info view-voter" 
                                                data-id="<?php echo $voter['id']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-voter" 
                                                data-id="<?php echo $voter['id']; ?>"
                                                data-name="<?php echo htmlspecialchars($voter['firstname'] . ' ' . $voter['lastname']); ?>">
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
                            Showing <?php echo count($voters); ?> of <?php echo $total_voters; ?> voters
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

<!-- Add Voter Modal -->
<div class="modal fade" id="addVoterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Voter</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../includes/process_voter.php">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label">ID Number *</label>
                        <input type="text" name="id_number" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">First Name *</label>
                        <input type="text" name="firstname" class="form-control" required pattern="[A-Za-z ]+">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Last Name *</label>
                        <input type="text" name="lastname" class="form-control" required pattern="[A-Za-z ]+">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone *</label>
                        <input type="text" name="phone" class="form-control" required pattern="07[38]\d{7}" maxlength="10">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Course *</label>
                        <input type="text" name="course" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Voter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>