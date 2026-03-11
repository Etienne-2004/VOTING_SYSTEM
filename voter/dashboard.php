<?php
require_once '../includes/auth.php';
requireVoter();

// Get voter information
$stmt = $db->prepare("SELECT * FROM voters WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$voter = $stmt->fetch(PDO::FETCH_ASSOC);

// Check if voter has already voted
$has_voted = $voter['has_voted'] == '1';

// Get available positions count
$positions_count = $db->query("SELECT COUNT(*) FROM positions")->fetchColumn();
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h1 class="h3 mb-4">Voter Dashboard</h1>
            
            <!-- Welcome Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user"></i> Welcome, <?php echo htmlspecialchars($_SESSION['firstname']); ?>!
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <p class="lead">Welcome to the IPRC Karongi Student Union Election Voting System.</p>
                            
                            <?php if ($has_voted): ?>
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle"></i> 
                                    <strong>Thank you for voting!</strong> You have already submitted your vote.
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> 
                                    <strong>Ready to vote?</strong> You have <?php echo $positions_count; ?> position(s) to vote for.
                                </div>
                            <?php endif; ?>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-vote-yea fa-2x text-primary mb-2"></i>
                                            <h5>Voting Status</h5>
                                            <p class="mb-0">
                                                <?php if ($has_voted): ?>
                                                    <span class="badge bg-success">Voted</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Not Voted</span>
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <i class="fas fa-briefcase fa-2x text-info mb-2"></i>
                                            <h5>Positions</h5>
                                            <p class="mb-0"><?php echo $positions_count; ?> Available</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center">
                            <img src="<?php echo htmlspecialchars($voter['profile_picture'] ?? '../assets/images/default-avatar.png'); ?>" 
                                 alt="Profile" class="rounded-circle shadow" width="150" height="150"
                                 onerror="this.src='../assets/images/default-avatar.png'">
                            <h5 class="mt-3"><?php echo htmlspecialchars($voter['firstname'] . ' ' . $voter['lastname']); ?></h5>
                            <p class="text-muted">ID: <?php echo htmlspecialchars($voter['id_number'] ?? 'N/A'); ?></p>
                            <p class="text-muted">Course: <?php echo htmlspecialchars($voter['course'] ?? 'Not specified'); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-vote-yea fa-3x text-primary mb-3"></i>
                            <h5>Cast Your Vote</h5>
                            <p>Vote for your preferred candidates in different positions</p>
                            <?php if ($has_voted): ?>
                                <button class="btn btn-outline-primary" disabled>
                                    <i class="fas fa-check"></i> Already Voted
                                </button>
                            <?php else: ?>
                                <a href="vote.php" class="btn btn-primary">
                                    <i class="fas fa-vote-yea"></i> Vote Now
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-poll fa-3x text-success mb-3"></i>
                            <h5>View Results</h5>
                            <p>See live election results and candidate performances</p>
                            <a href="results.php" class="btn btn-success">
                                <i class="fas fa-chart-bar"></i> View Results
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card shadow h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-user-circle fa-3x text-info mb-3"></i>
                            <h5>My Profile</h5>
                            <p>View and update your personal information</p>
                            <a href="profile.php" class="btn btn-info">
                                <i class="fas fa-user"></i> View Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Election Information -->
            <div class="card shadow mt-4">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle"></i> Election Information
                    </h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <i class="fas fa-calendar text-primary me-2"></i>
                            <strong>Voting Period:</strong> May 16, 2024 - May 20, 2024
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-clock text-warning me-2"></i>
                            <strong>Voting Time:</strong> 8:00 AM - 5:00 PM Daily
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                            <strong>Important:</strong> Each student can vote only once
                        </li>
                        <li class="list-group-item">
                            <i class="fas fa-ban text-danger me-2"></i>
                            <strong>Note:</strong> You cannot change your vote after submission
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>