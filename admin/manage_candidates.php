<?php
require_once '../includes/auth.php';
requireAdmin();

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Get total candidates
$stmt = $db->query("SELECT COUNT(*) FROM candidates");
$total_candidates = $stmt->fetchColumn();
$total_pages = ceil($total_candidates / $limit);

// Get candidates with pagination
$stmt = $db->prepare("
    SELECT c.*, p.title as position_title, v.firstname, v.lastname 
    FROM candidates c 
    LEFT JOIN positions p ON c.position_id = p.id 
    LEFT JOIN voters v ON c.voter_id = v.id 
    ORDER BY c.created_at DESC 
    LIMIT ? OFFSET ?
");
$stmt->bindValue(1, $limit, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get positions for dropdown
$positions = $db->query("SELECT * FROM positions ORDER BY title")->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3">Manage Candidates</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCandidateModal">
                    <i class="fas fa-plus"></i> Add Candidate
                </button>
            </div>

            <!-- Candidates Table -->
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">Candidates List</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>Party</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($candidates as $candidate): ?>
                                <tr>
                                    <td><input type="checkbox" class="candidate-check" value="<?php echo $candidate['id']; ?>"></td>
                                    <td>
                                        <img src="<?php echo $candidate['photo'] ? '../assets/images/uploads/' . $candidate['photo'] : '../assets/images/default.png'; ?>" 
                                             alt="Candidate" class="rounded-circle" width="40" height="40">
                                    </td>
                                    <td><?php echo htmlspecialchars($candidate['firstname'] . ' ' . $candidate['lastname']); ?></td>
                                    <td><?php echo htmlspecialchars($candidate['position_title']); ?></td>
                                    <td><?php echo htmlspecialchars($candidate['party']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($candidate['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary edit-candidate" 
                                                data-id="<?php echo $candidate['id']; ?>">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-info view-candidate" 
                                                data-id="<?php echo $candidate['id']; ?>">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-candidate" 
                                                data-id="<?php echo $candidate['id']; ?>"
                                                data-name="<?php echo htmlspecialchars($candidate['firstname'] . ' ' . $candidate['lastname']); ?>">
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
                            Showing <?php echo count($candidates); ?> of <?php echo $total_candidates; ?> candidates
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

<!-- Add Candidate Modal -->
<div class="modal fade" id="addCandidateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Candidate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../includes/process_candidate.php" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label">Select Voter</label>
                        <select name="voter_id" class="form-control" required>
                            <option value="">Select Voter</option>
                            <?php
                            $voters = $db->query("SELECT id, id_number, firstname, lastname FROM voters ORDER BY firstname")->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($voters as $voter): ?>
                            <option value="<?php echo $voter['id']; ?>">
                                <?php echo htmlspecialchars($voter['firstname'] . ' ' . $voter['lastname'] . ' (' . $voter['id_number'] . ')'); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Position</label>
                        <select name="position_id" class="form-control" required>
                            <option value="">Select Position</option>
                            <?php foreach ($positions as $position): ?>
                            <option value="<?php echo $position['id']; ?>">
                                <?php echo htmlspecialchars($position['title']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Party</label>
                        <input type="text" name="party" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo (JPG only, max 50KB)</label>
                        <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Manifesto</label>
                        <textarea name="manifesto" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Candidate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>