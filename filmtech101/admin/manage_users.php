<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db_connection.php';

// Add new user logic here
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - FilmTech</title>
    <!-- Add your stylesheets -->
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar tech-nav navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand console-title" href="dashboard.php">
                <i class="fas fa-terminal me-2"></i>FILMTECH
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <?php echo $_SESSION['username']; ?></span>
                <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h2><i class="fas fa-users me-2"></i>User Management</h2>
        
        <div class="dashboard-card card mt-4">
            <div class="card-header">
                <h5 class="m-0"><i class="fas fa-user-plus me-2"></i>Add New User</h5>
            </div>
            <div class="card-body">
                <form method="post">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="username" placeholder="Username" required>
                        </div>
                        <div class="col-md-4">
                            <input type="email" class="form-control" name="email" placeholder="Email" required>
                        </div>
                        <div class="col-md-4">
                            <input type="password" class="form-control" name="password" placeholder="Password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn glow-button mt-3">
                        <i class="fas fa-plus me-1"></i> Add User
                    </button>
                </form>
            </div>
        </div>

        <!-- User list would go here -->
    </div>
</body>
</html>