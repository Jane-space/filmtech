<?php
session_start();
require_once '../includes/db_connection.php';

$error = '';
$success = '';
$valid_token = false;

// Check if token is provided and valid
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    $sql = "SELECT * FROM password_resets WHERE token = :token AND expires_at > NOW()";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":token", $token, PDO::PARAM_STR);
    $stmt->execute();
    
    $reset_request = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($reset_request) {
        $valid_token = true;
        $email = $reset_request['email'];
        
        // Handle password reset form submission
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $new_password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            if ($new_password === $confirm_password) {
                if (strlen($new_password) >= 8) {
                    // HASH THE PASSWORD before storing it
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    
                    // Update user password with the HASHED password
                    $sql = "UPDATE users SET password = :password WHERE email = :email";
                    $stmt = $pdo->prepare($sql);
                    $stmt->bindParam(":password", $hashed_password, PDO::PARAM_STR);
                    $stmt->bindParam(":email", $email, PDO::PARAM_STR);
                    
                    if ($stmt->execute()) {
                        // Delete used token
                        $sql = "DELETE FROM password_resets WHERE token = :token";
                        $stmt = $pdo->prepare($sql);
                        $stmt->bindParam(":token", $token, PDO::PARAM_STR);
                        $stmt->execute();
                        
                        $success = "Password reset successfully! You can now <a href='login.php'>login</a> with your new password.";
                        $valid_token = false; // Token used, no longer valid
                    } else {
                        $error = "Error updating password.";
                    }
                } else {
                    $error = "Password must be at least 8 characters long.";
                }
            } else {
                $error = "Passwords do not match.";
            }
        }
    } else {
        $error = "Invalid or expired reset token.";
    }
} else {
    $error = "No reset token provided.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - FilmTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header text-center">
                <h1 class="console-title"><i class="fas fa-lock me-2"></i>Set New Password</h1>
            </div>
            
            <div class="p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if ($valid_token): ?>
                <form method="post" class="login-form">
                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock me-2"></i>New Password:
                        </label>
                        <input type="password" class="form-control login-input" id="password" name="password" required 
                               placeholder="Enter new password (min. 8 characters)" minlength="8">
                    </div>

                    <div class="form-group">
                        <label for="confirm_password" class="form-label">
                            <i class="fas fa-lock me-2"></i>Confirm Password:
                        </label>
                        <input type="password" class="form-control login-input" id="confirm_password" name="confirm_password" required 
                               placeholder="Confirm your new password" minlength="8">
                    </div>

                    <button type="submit" class="btn login-btn">
                        <i class="fas fa-save me-2"></i> Reset Password
                    </button>
                </form>
                <?php endif; ?>
                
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