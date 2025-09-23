<?php
session_start();
// Redirect if already logged in as admin
if ((isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) || 
    (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true)) {
    // Check if user has admin role
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FILMTECH Admin</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Roboto+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <!-- Our Custom Admin CSS -->
    <link rel="stylesheet" href="css/admin-style.css">
    <style>
        .login-container {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--main-bg-color) 0%, #0c1a2f 50%, #09121f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-tech-bg {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0.1;
        }
        
        .login-tech-element {
            position: absolute;
            opacity: 0.1;
            border-radius: 10px;
        }
        
        .login-tech-element.circle {
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, var(--primary-blue) 0%, transparent 70%);
            top: 20%;
            left: 15%;
            animation: float 6s ease-in-out infinite;
        }
        
        .login-tech-element.square {
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, var(--accent-blue) 0%, transparent 70%);
            bottom: 25%;
            right: 20%;
            animation: float 8s ease-in-out infinite;
        }
        
        .login-card {
            background: rgba(17, 34, 64, 0.95) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(30, 144, 255, 0.3);
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            border-bottom: 1px solid rgba(30, 144, 255, 0.3);
            background: linear-gradient(45deg, rgba(30, 144, 255, 0.1), rgba(0, 191, 255, 0.1));
        }
        
        .login-input {
            background: rgba(13, 32, 58, 0.8) !important;
            border: 1px solid rgba(30, 144, 255, 0.4) !important;
            color: var(--text-light) !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .login-input:focus {
            background: rgba(13, 32, 58, 0.9) !important;
            border-color: var(--primary-blue) !important;
            box-shadow: 0 0 0 0.2rem rgba(30, 144, 255, 0.25) !important;
            color: var(--text-light) !important;
        }
        
        .login-input::placeholder {
            color: #6c757d !important;
        }
        
        .login-btn {
            background: linear-gradient(45deg, var(--primary-blue), var(--accent-blue));
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(30, 144, 255, 0.4);
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(30, 144, 255, 0.6);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        
        .forgot-password-link {
            color: var(--accent-blue);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .forgot-password-link:hover {
            color: var(--primary-blue);
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Animated Tech Background -->
    <div class="login-tech-bg">
        <div class="login-tech-element circle"></div>
        <div class="login-tech-element square"></div>
    </div>

    <div class="login-container">
        <div class="login-card card">
            <div class="login-header card-header text-center py-4">
                <div class="text-center mb-3">
                    <?php if (file_exists('images/logo.png')): ?>
                        <img src="images/logo.png" alt="FILM TECH ENTERPRISES" class="navbar-logo" style="height: 60px;">
                    <?php else: ?>
                        <div class="text-logo" style="font-size: 2rem;">
                            FILMTECH
                            <span class="text-logo-small" style="font-size: 1rem;">ENTERPRISES</span>
                        </div>
                    <?php endif; ?>
                </div>
                <h4 class="m-0 console-title"><i class="fas fa-terminal me-2"></i>SYSTEM ACCESS</h4>
            </div>
            
            <div class="card-body p-4">
                <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>Invalid username or password.
                    </div>
                <?php endif; ?>
                
                <form action="login_process.php" method="post">
                    <div class="mb-4">
                        <label for="username" class="form-label text-light">
                            <i class="fas fa-user me-2"></i>Username
                        </label>
                        <input type="text" class="form-control login-input py-2" id="username" name="username" required 
                               placeholder="Enter your username">
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="form-label text-light">
                            <i class="fas fa-lock me-2"></i>Password
                        </label>
                        <input type="password" class="form-control login-input py-2" id="password" name="password" required 
                               placeholder="Enter your password">
                    </div>
                    
                    <button type="submit" class="btn login-btn w-100 py-2">
                        <i class="fas fa-sign-in-alt me-2"></i> SECURE LOGIN
                    </button>
                </form>
                
                <!-- ADDED FORGOT PASSWORD LINK HERE -->
                <div class="text-center mt-4">
                    <a href="forgot_password.php" class="forgot-password-link">
                        <i class="fas fa-key me-1"></i> Forgot Password?
                    </a>
                </div>
                
                <div class="text-center mt-2">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt me-1"></i> Secure Admin Access
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & Popper.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>