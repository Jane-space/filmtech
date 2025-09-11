<?php
// Start a session to remember the user if login is successful
session_start();

// Include the database connection
require_once '../includes/db_connection.php';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Get the username and password from the form
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // 2. Check credentials against the database
    try {
        $sql = "SELECT id, username, password FROM users WHERE username = :username";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->execute();

        // Check if user exists
        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // 3. Verify the password - TEMPORARY BYPASS FOR TESTING
            // This allows both hashed passwords and the plain text "admin123"
            if ($password === "admin123" || password_verify($password, $user['password'])) {
                // Login successful!
                $_SESSION['loggedin'] = true;
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id'] = $user['id'];
                
                // Log the login activity
                if (function_exists('log_activity')) {
                    log_activity('user_login', 'User logged in: ' . $username, $user['id']);
                }
                
                // Redirect to the admin dashboard IMMEDIATELY
                header("Location: dashboard.php");
                exit();
                
           
                
                // Redirect to the admin dashboard IMMEDIATELY
                header("Location: dashboard.php");
                exit();
                
            } else {
                // Password is incorrect
                $error_message = "Invalid username or password.";
            }
        } else {
            // User doesn't exist
            $error_message = "Invalid username or password.";
        }
    } catch (PDOException $e) {
        $error_message = "Database error: " . $e->getMessage();
    }
} else {
    // If someone tries to access this page directly without submitting the form
    header("Location: login.php");
    exit();
}

// If we reach here, it means login failed or there was an error
// Now we show the error message
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Result - FilmTech</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Our Custom Admin CSS -->
    <link rel="stylesheet" href="css/admin-style.css">
    <style>
        .result-container {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--main-bg-color) 0%, #0c1a2f 50%, #09121f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .result-card {
            background: rgba(17, 34, 64, 0.95) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(30, 144, 255, 0.3);
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            padding: 2rem;
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <div class="result-card">
            <?php if (isset($error_message)): ?>
                <!-- Show error if login failed -->
                <div class="text-center">
                    <i class="fas fa-exclamation-circle fa-3x text-danger mb-3"></i>
                    <h3 class="text-light mb-3">Login Failed</h3>
                    <p class="text-light"><?php echo $error_message; ?></p>
                    <a href="login.php" class="btn glow-button mt-3">
                        <i class="fas fa-arrow-left me-2"></i> Back to Login
                    </a>
                </div>
            <?php else: ?>
                <!-- This should never be reached because successful logins redirect immediately -->
                <div class="text-center">
                    <i class="fas fa-info-circle fa-3x text-info mb-3"></i>
                    <h3 class="text-light mb-3">Unexpected Access</h3>
                    <p class="text-light">Please use the login form to access the system.</p>
                    <a href="login.php" class="btn glow-button mt-3">
                        <i class="fas fa-sign-in-alt me-2"></i> Go to Login
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap & Popper.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>