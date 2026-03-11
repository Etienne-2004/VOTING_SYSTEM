<?php
require_once '../includes/auth.php';
requireVoter();

// Get election results
$results = [];
$positions = $db->query("SELECT * FROM positions")->fetchAll(PDO::FETCH_ASSOC);

foreach ($positions as $position) {
    $stmt = $db->prepare("
        SELECT c.id, c.party, v.firstname, v.lastname, v.profile_picture, COUNT(votes.id) as vote_count
        FROM candidates c
        LEFT JOIN voters v ON c.voter_id = v.id
        LEFT JOIN votes ON votes.candidate_id = c.id
        WHERE c.position_id = ?
        GROUP BY c.id
        ORDER BY vote_count DESC
    ");
    $stmt->execute([$position['id']]);
    $candidates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $results[$position['title']] = $candidates;
}

// Get voting statistics
$total_voters = $db->query("SELECT COUNT(*) FROM voters")->fetchColumn();
$voted_count = $db->query("SELECT COUNT(*) FROM voters WHERE has_voted = '1'")->fetchColumn();
$not_voted_count = $total_voters - $voted_count;
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h1 class="h3 mb-4">Election Results</h1>
            
            <!-- Voting Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h5>Total Voters</h5>
                            <h2><?php echo $total_voters; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h5>Voted</h5>
                            <h2><?php echo $voted_count; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body text-center">
                            <h5>Not Voted</h5>
                            <h2><?php echo $not_voted_count; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h5>Turnout</h5>
                            <h2><?php echo $total_voters > 0 ? round(($voted_count / $total_voters) * 100, 1) : 0; ?>%</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Results by Position -->
            <?php foreach ($results as $position => $candidates): ?>
            <div class="card shadow mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0"><?php echo htmlspecialchars($position); ?></h5>
                </div>
                <div class="card-body">
                    <?php if (empty($candidates)): ?>
                        <p class="text-muted">No candidates for this position.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Rank</th>
                                        <th>Candidate</th>
                                        <th>Party</th>
                                        <th>Votes</th>
                                        <th>Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $total_votes = array_sum(array_column($candidates, 'vote_count'));
                                    $rank = 1;
                                    foreach ($candidates as $candidate): 
                                        $percentage = $total_votes > 0 ? round(($candidate['vote_count'] / $total_votes) * 100, 1) : 0;
                                    ?>
                                    <tr class="<?php echo $rank == 1 ? 'table-success' : ''; ?>">
                                        <td>
                                            <?php if ($rank == 1): ?>
                                                <span class="badge bg-success">Winner</span>
                                            <?php else: ?>
                                                #<?php echo $rank; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?php echo $candidate['profile_picture'] ? '../assets/images/uploads/' . $candidate['profile_picture'] : '../assets/images/default.png'; ?>" 
                                                     alt="Candidate" class="rounded-circle me-2" width="40" height="40">
                                                <?php echo htmlspecialchars($candidate['firstname'] . ' ' . $candidate['lastname']); ?>
                                            </div>
                                        </td>
                                        <td><?php echo htmlspecialchars($candidate['party']); ?></td>
                                        <td><?php echo $candidate['vote_count']; ?></td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" style="width: <?php echo $percentage; ?>%">
                                                    <?php echo $percentage; ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php 
                                    $rank++;
                                    endforeach; 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>