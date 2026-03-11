<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IPRC Karongi Voting System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto text-center">
                <h1>Welcome to Voting System</h1>
                <p>System is installed successfully!</p>
                <div class="mt-4">
                    <a href="admin/login.php" class="btn btn-primary">Admin Login</a>
                    <a href="voter/register.php" class="btn btn-success">Voter Registration</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>