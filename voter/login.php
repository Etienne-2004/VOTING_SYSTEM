<?php
require_once '../includes/config.php';
require_once '../includes/database.php';

$error = '';

if ($_POST) {
    $id_number = trim($_POST['id_number']);
    $password = $_POST['password'];
    
    if (empty($id_number) || empty($password)) {
        $error = "Please enter both ID number and password";
    } else {
        // Check voter credentials
        $stmt = $db->prepare("SELECT * FROM voters WHERE id_number = ?");
        $stmt->execute([$id_number]);
        $voter = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($voter && password_verify($password, $voter['password'])) {
            $_SESSION['user_id'] = $voter['id'];
            $_SESSION['user_type'] = 'voter';
            $_SESSION['firstname'] = $voter['firstname'];
            $_SESSION['lastname'] = $voter['lastname'];
            $_SESSION['email'] = $voter['email'];
            $_SESSION['id_number'] = $voter['id_number'];
            $_SESSION['profile_picture'] = $voter['profile_picture'] ?? '../assets/images/default.png';
            $_SESSION['has_voted'] = $voter['has_voted'];
            
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Wrong ID number or password";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Login - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h3 class="text-center mb-0">
                            <i class="fas fa-user"></i> Voter Login
                        </h3>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">ID Number</label>
                                <input type="text" name="id_number" class="form-control" required 
                                       value="<?php echo $_POST['id_number'] ?? ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="register.php" class="text-decoration-none">
                                Don't have an account? Register here
                            </a>
                            <br>
                            <a href="../admin/login.php" class="text-decoration-none">
                                Admin Login
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>