<?php
// client/login.php
include '../includes/config.php';

$errors = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username)) {
        $errors['username'] = 'Username is required';
    }
    
    if (empty($password)) {
        $errors['password'] = 'Password is required';
    }
    
    // If no validation errors, check credentials
    if (empty($errors)) {
        // First check what columns exist in the users table
        try {
            $check_columns = $conn->query("DESCRIBE users");
            $available_columns = [];
            while ($col = $check_columns->fetch_assoc()) {
                $available_columns[] = $col['Field'];
            }
            
            // Build query based on available columns
            $select_columns = ['id', 'username', 'password'];
            if (in_array('email', $available_columns)) $select_columns[] = 'email';
            if (in_array('first_name', $available_columns)) $select_columns[] = 'first_name';
            if (in_array('last_name', $available_columns)) $select_columns[] = 'last_name';
            if (in_array('role', $available_columns)) $select_columns[] = 'role';
            
            $query = "SELECT " . implode(', ', $select_columns) . " FROM users WHERE username = ?";
            if (in_array('is_active', $available_columns)) {
                $query .= " AND is_active = 1";
            }
            
            $stmt = $conn->prepare($query);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
        
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Login successful - start session
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = isset($user['email']) ? $user['email'] : '';
                $_SESSION['first_name'] = isset($user['first_name']) ? $user['first_name'] : 'User';
                $_SESSION['last_name'] = isset($user['last_name']) ? $user['last_name'] : '';
                $_SESSION['role'] = isset($user['role']) ? $user['role'] : 'customer';
                
                // Update last login time
                $update_query = "UPDATE users SET last_login = NOW() WHERE id = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->bind_param("i", $user['id']);
                $update_stmt->execute();
                
                // Redirect based on role
                if ($_SESSION['role'] === 'admin') {
                    // Admin goes to admin login page
                    header("Location: ../admin/login.php");
                } else {
                    // Customer goes to customer dashboard or home
                    header("Location: customer_dashboard.php");
                }
                exit();
                
            } else {
                $errors['login'] = 'Invalid username or password';
            }
        } else {
            $errors['login'] = 'Invalid username or password';
        }
        
        } catch (Exception $e) {
            $errors['login'] = 'Database error occurred. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FilmTech Enterprise</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }

        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo h1 {
            color: #333;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .logo p {
            color: #666;
            font-size: 1rem;
        }

        .form-label {
            font-weight: 600;
            color: #333;
        }

        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .back-link, .signup-link {
            text-align: center;
            margin-top: 1rem;
        }

        .back-link a, .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .back-link a:hover, .signup-link a:hover {
            text-decoration: underline;
        }
        
        .signup-link {
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }
        
        .demo-accounts {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        
        .demo-accounts h6 {
            color: #495057;
            margin-bottom: 0.5rem;
        }
        
        .demo-accounts small {
            display: block;
            color: #6c757d;
            margin-bottom: 0.25rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1><i class="fas fa-laptop"></i> FilmTech Enterprise</h1>
            <p>Sign in to your account</p>
        </div>
        
        <!-- Demo Accounts Info -->
        <div class="demo-accounts">
            <h6><i class="fas fa-info-circle"></i> Demo Accounts:</h6>
            <small><strong>Admin:</strong> username: admin, password: admin123</small>
            <small><strong>Customer:</strong> Create a new account or use existing credentials</small>
        </div>

        <?php if (isset($errors['login'])): ?>
            <div class="alert alert-danger">
                <i class="fas fa-times-circle"></i> <?php echo $errors['login']; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username *</label>
                <input type="text" class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>" 
                       id="username" name="username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
                <?php if (isset($errors['username'])): ?>
                    <div class="invalid-feedback"><?php echo $errors['username']; ?></div>
                <?php endif; ?>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password *</label>
                <input type="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                       id="password" name="password" required>
                <?php if (isset($errors['password'])): ?>
                    <div class="invalid-feedback"><?php echo $errors['password']; ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-login btn-primary w-100">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>
        
        <div class="signup-link">
            <p class="mb-0">Don't have an account? <a href="signup.php">Create one here</a></p>
        </div>

        <div class="back-link">
            <a href="../index.php"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
