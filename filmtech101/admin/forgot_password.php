<?php
session_start();
// Redirect if already logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: dashboard.php");
    exit();
}

require_once '../includes/db_connection.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    
    // Check if email exists in users table
    try {
        $sql = "SELECT id FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":email", $email, PDO::PARAM_STR);
        $stmt->execute();
        
        if ($stmt->rowCount() == 1) {
            // Generate unique token
            $token = bin2hex(random_bytes(50));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Delete any existing tokens for this email
            $delete_sql = "DELETE FROM password_resets WHERE email = :email";
            $delete_stmt = $pdo->prepare($delete_sql);
            $delete_stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $delete_stmt->execute();
            
            // Store new token in database
            $insert_sql = "INSERT INTO password_resets (email, token, expires_at) VALUES (:email, :token, :expires_at)";
            $insert_stmt = $pdo->prepare($insert_sql);
            $insert_stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $insert_stmt->bindParam(":token", $token, PDO::PARAM_STR);
            $insert_stmt->bindParam(":expires_at", $expires, PDO::PARAM_STR);
            
            if ($insert_stmt->execute()) {
                // For development: show the reset link on the page
                $reset_link = "http://localhost/filmtech101/admin/reset_password.php?token=" . $token;
                $message = "<div class='alert alert-success'>Password reset link generated: <br><a href='$reset_link' target='_blank'>$reset_link</a><br><small>(In production, this would be sent via email)</small></div>";
            }
        } else {
            // Don't reveal whether email exists or not
            $message = "<div class='alert alert-info'>If that email exists in our system, a reset link has been generated.</div>";
        }
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - FilmTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header text-center">
                <h1 class="console-title"><i class="fas fa-key me-2"></i>Reset Password</h1>
                <p class="text-muted mt-2">Enter your email to receive a reset link</p>
            </div>
            
            <div class="p-4">
                <?php echo $message; ?>

                <form method="post" class="login-form">
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope me-2"></i>Email Address:
                        </label>
                        <input type="email" class="form-control login-input" id="email" name="email" required 
                               placeholder="Enter your email address" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>

                    <button type="submit" class="btn login-btn">
                        <i class="fas fa-paper-plane me-2"></i> Generate Reset Link
                    </button>
                </form>
                
                <div class="text-center mt-3">
                    <a href="login.php" class="text-info">
                        <i class="fas fa-arrow-left me-1"></i> Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>