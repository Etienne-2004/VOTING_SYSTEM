<?php
require_once '../includes/config.php';
require_once '../includes/database.php';

$error = '';
$success = '';

if ($_POST) {
    $id_number = trim($_POST['id_number']);
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($id_number) || empty($firstname) || empty($lastname) || empty($email) || empty($phone) || empty($course) || empty($password)) {
        $error = "All fields are required!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    }
    elseif (!preg_match('/^07[38]\d{7}$/', $phone)) {
        $error = "Phone must be 10 digits starting with 078 or 073!";
    }
    elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters!";
    }
    elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/', $password)) {
        $error = "Password must include uppercase, lowercase, number and special character!";
    }
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    }
    elseif (stripos($password, $firstname) !== false || stripos($password, $lastname) !== false) {
        $error = "Password cannot contain your name!";
    }
    else {
        // Check if ID number already exists
        $stmt = $db->prepare("SELECT id FROM voters WHERE id_number = ?");
        $stmt->execute([$id_number]);
        if ($stmt->rowCount() > 0) {
            $error = "ID Number already registered!";
        }
        else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert voter
            $stmt = $db->prepare("INSERT INTO voters (id_number, firstname, lastname, email, phone, course, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$id_number, $firstname, $lastname, $email, $phone, $course, $hashed_password])) {
                $success = "Registration successful! You can now login.";
                // Clear form
                $_POST = array();
            }
            else {
                $error = "Registration failed! Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter Registration - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h3 class="text-center mb-0">Voter Registration</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">ID Number *</label>
                                <input type="text" name="id_number" class="form-control" required 
                                       value="<?php echo $_POST['id_number'] ?? ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="firstname" class="form-control" required 
                                       pattern="[A-Za-z ]+" value="<?php echo $_POST['firstname'] ?? ''; ?>">
                                <small class="text-muted">Text only, no numbers</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="lastname" class="form-control" required 
                                       pattern="[A-Za-z ]+" value="<?php echo $_POST['lastname'] ?? ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required 
                                       value="<?php echo $_POST['email'] ?? ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="text" name="phone" class="form-control" required 
                                       pattern="07[38]\d{7}" maxlength="10" 
                                       value="<?php echo $_POST['phone'] ?? ''; ?>">
                                <small class="text-muted">10 digits starting with 078 or 073</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Course *</label>
                                <input type="text" name="course" class="form-control" required 
                                       value="<?php echo $_POST['course'] ?? ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Password *</label>
                                <input type="password" name="password" class="form-control" required>
                                <small class="text-muted">Min 8 chars with uppercase, lowercase, number & special character</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Confirm Password *</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-user-plus"></i> Register
                            </button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="login.php">Already have an account? Login here</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>