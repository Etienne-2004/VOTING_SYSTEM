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

// Process vote submission
if ($_POST) {
    try {
        $db->beginTransaction();
        
        // Get all position votes
        $votes = [];
        foreach ($_POST as $key => $value) {
            if (strpos($key, 'position_') === 0) {
                $position_id = substr($key, 9);
                $candidate_id = $value;
                $votes[$position_id] = $candidate_id;
            }
        }
        
        // Insert votes
        foreach ($votes as $position_id => $candidate_id) {
            $stmt = $db->prepare("INSERT INTO votes (voter_id, position_id, candidate_id) VALUES (?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $position_id, $candidate_id]);
        }
        
        // Mark voter as voted
        $stmt = $db->prepare("UPDATE voters SET has_voted = '1' WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        
        $db->commit();
        
        $_SESSION['success'] = "Your vote has been submitted successfully!";
        header("Location: dashboard.php");
        exit;
        
    } catch (Exception $e) {
        $db->rollBack();
        $_SESSION['error'] = "Error submitting vote: " . $e->getMessage();
        header("Location: vote.php");
        exit;
    }
} else {
    header("Location: vote.php");
    exit;
}
?>