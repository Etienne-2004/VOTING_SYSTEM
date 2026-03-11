<?php
require_once '../includes/auth.php';
requireVoter();

// Check if voter has already voted
$stmt = $db->prepare("SELECT has_voted FROM voters WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$voter = $stmt->fetch(PDO::FETCH_ASSOC);

if ($voter['has_voted'] == '1') {
    $_SESSION['error'] = "You have already voted!";
    header("Location: dashboard.php");
    exit;
}

// Get all positions with their candidates
$positions = $db->query("
    SELECT p.*, 
           (SELECT COUNT(*) FROM candidates c WHERE c.position_id = p.id) as candidate_count
    FROM positions p 
    ORDER BY p.title
")->fetchAll(PDO::FETCH_ASSOC);

// Get candidates for each position
foreach ($positions as &$position) {
    $stmt = $db->prepare("
        SELECT c.*, v.firstname, v.lastname, v.profile_picture
        FROM candidates c 
        LEFT JOIN voters v ON c.voter_id = v.id 
        WHERE c.position_id = ?
    ");
    $stmt->execute([$position['id']]);
    $position['candidates'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
unset($position); // Break reference
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h1 class="h3 mb-4">Cast Your Vote</h1>
            
            <?php if (empty($positions)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No positions available for voting at the moment.
                </div>
            <?php else: ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Important:</strong> You can only vote once. Your vote cannot be changed after submission.
                </div>

                <form method="POST" action="ballot.php" id="voteForm">
                    <?php foreach ($positions as $position): ?>
                    <div class="card shadow mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">
                                <?php echo htmlspecialchars($position['title']); ?>
                                <span class="badge bg-light text-dark float-end">
                                    <?php echo $position['candidate_count']; ?> Candidate(s)
                                </span>
                            </h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($position['description'])): ?>
                                <p class="text-muted"><?php echo htmlspecialchars($position['description']); ?></p>
                            <?php endif; ?>
                            
                            <?php if (empty($position['candidates'])): ?>
                                <div class="alert alert-info">
                                    No candidates available for this position.
                                </div>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach ($position['candidates'] as $candidate): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card candidate-card h-100">
                                            <div class="card-body">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" 
                                                           name="position_<?php echo $position['id']; ?>" 
                                                           value="<?php echo $candidate['id']; ?>" 
                                                           id="candidate_<?php echo $candidate['id']; ?>" 
                                                           required>
                                                    <label class="form-check-label w-100" for="candidate_<?php echo $candidate['id']; ?>">
                                                        <div class="d-flex align-items-center">
                                                            <img src="<?php echo $candidate['profile_picture'] ? '../assets/images/uploads/' . $candidate['profile_picture'] : '../assets/images/default.png'; ?>" 
                                                                 alt="Candidate" class="rounded-circle me-3" width="60" height="60">
                                                            <div>
                                                                <h6 class="mb-1"><?php echo htmlspecialchars($candidate['firstname'] . ' ' . $candidate['lastname']); ?></h6>
                                                                <?php if (!empty($candidate['party'])): ?>
                                                                    <small class="text-muted">Party: <?php echo htmlspecialchars($candidate['party']); ?></small>
                                                                <?php endif; ?>
                                                                <?php if (!empty($candidate['manifesto'])): ?>
                                                                    <p class="mb-0 small"><?php echo htmlspecialchars(substr($candidate['manifesto'], 0, 100)); ?>...</p>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div class="card shadow">
                        <div class="card-body text-center">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                Please review your choices carefully before submitting. You cannot change your vote after submission.
                            </div>
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-paper-plane"></i> Submit Vote
                            </button>
                            <a href="dashboard.php" class="btn btn-secondary btn-lg ms-2">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>