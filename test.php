<?php
// test.php - Test page to verify functionality
include 'includes/config.php';

// Check database connection
$db_status = $conn ? "✅ Connected" : "❌ Failed";

// Check if tables exist
$tables_to_check = ['categories', 'products', 'orders', 'order_items', 'users'];
$table_status = [];

foreach ($tables_to_check as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    $table_status[$table] = $result && $result->num_rows > 0 ? "✅ Exists" : "❌ Missing";
}

// Check if files exist
$files_to_check = [
    'client/about.php' => 'About Page',
    'client/checkout.php' => 'Checkout Page',
    'client/cart.php' => 'Cart Page',
    'client/signup.php' => 'Signup Page',
    'client/login.php' => 'Login Page',
    'client/customer_dashboard.php' => 'Customer Dashboard',
    'client/navbar.php' => 'Navigation',
    'client/footer.php' => 'Footer',
    'client/order_success.php' => 'Order Success Page',
    'admin/login.php' => 'Admin Login',
    'admin/login_process.php' => 'Admin Login Process',
    'includes/config.php' => 'Configuration File'
];

$file_status = [];
foreach ($files_to_check as $file => $description) {
    $file_status[$file] = file_exists($file) ? "✅ Exists" : "❌ Missing";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FilmTech101 - System Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .status-good { color: #28a745; }
        .status-bad { color: #dc3545; }
        .test-card { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4"><i class="fas fa-laptop"></i> FilmTech101 System Test</h1>
        
        <!-- Database Status -->
        <div class="card test-card">
            <div class="card-header">
                <h3><i class="fas fa-database"></i> Database Status</h3>
            </div>
            <div class="card-body">
                <p><strong>Connection:</strong> <span class="<?php echo $conn ? 'status-good' : 'status-bad'; ?>"><?php echo $db_status; ?></span></p>
                
                <h5>Tables Status:</h5>
                <ul class="list-unstyled">
                    <?php foreach ($table_status as $table => $status): ?>
                    <li><strong><?php echo $table; ?>:</strong> <span class="<?php echo strpos($status, '✅') !== false ? 'status-good' : 'status-bad'; ?>"><?php echo $status; ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        
        <!-- File Status -->
        <div class="card test-card">
            <div class="card-header">
                <h3><i class="fas fa-file-code"></i> Files Status</h3>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <?php foreach ($file_status as $file => $status): ?>
                    <li><strong><?php echo $files_to_check[$file]; ?> (<?php echo $file; ?>):</strong> <span class="<?php echo strpos($status, '✅') !== false ? 'status-good' : 'status-bad'; ?>"><?php echo $status; ?></span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        
        <!-- Test Links -->
        <div class="card test-card">
            <div class="card-header">
                <h3><i class="fas fa-link"></i> Test Pages</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <a href="client/about.php" class="btn btn-primary w-100" target="_blank">
                            <i class="fas fa-info-circle"></i> Test About Page
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="client/cart.php" class="btn btn-success w-100" target="_blank">
                            <i class="fas fa-shopping-cart"></i> Test Cart Page
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="client/checkout.php" class="btn btn-warning w-100" target="_blank">
                            <i class="fas fa-credit-card"></i> Test Checkout Page
                        </a>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4 mb-3">
                        <a href="client/signup.php" class="btn btn-info w-100" target="_blank">
                            <i class="fas fa-user-plus"></i> Test Signup Page
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="client/login.php" class="btn btn-secondary w-100" target="_blank">
                            <i class="fas fa-sign-in-alt"></i> Test Login Page
                        </a>
                    </div>
                    <div class="col-md-4 mb-3">
                        <a href="admin/login.php" class="btn btn-dark w-100" target="_blank">
                            <i class="fas fa-shield-alt"></i> Test Admin Login
                        </a>
                    </div>
                </div>
                <p class="text-muted small">Note: To test checkout, you need to add items to cart first from the cart page.</p>
            </div>
        </div>
        
        <!-- Setup Database -->
        <div class="card test-card">
            <div class="card-header">
                <h3><i class="fas fa-tools"></i> Database Setup</h3>
            </div>
            <div class="card-body">
                <p>If any tables are missing, click the button below to create them:</p>
                <a href="setup_database.php" class="btn btn-danger" target="_blank">
                    <i class="fas fa-database"></i> Setup Database Tables
                </a>
            </div>
        </div>
        
        <!-- Instructions -->
        <div class="card test-card">
            <div class="card-header">
                <h3><i class="fas fa-list-check"></i> Testing Instructions</h3>
            </div>
            <div class="card-body">
                <h5>To test the Checkout Page:</h5>
                <ol>
                    <li>First, visit the <a href="client/cart.php" target="_blank">Cart Page</a></li>
                    <li>Add test products to your cart using the "Add to Cart" buttons</li>
                    <li>Click "Proceed to Checkout" to test the checkout functionality</li>
                    <li>Fill in the form and test different payment methods (Credit Card, PayPal, M-Pesa)</li>
                </ol>
                
                <h5>To test the About Page:</h5>
                <ol>
                    <li>Visit the <a href="client/about.php" target="_blank">About Page</a></li>
                    <li>Test the Google Maps link functionality</li>
                    <li>Test the WhatsApp float button</li>
                    <li>Test the contact form submission</li>
                    <li>Verify all links and interactive elements work properly</li>
                </ol>
                
                <h5>To test the Authentication System:</h5>
                <ol>
                    <li><strong>Customer Signup:</strong> Visit <a href="client/signup.php" target="_blank">Signup Page</a> and create a new customer account</li>
                    <li><strong>Customer Login:</strong> Visit <a href="client/login.php" target="_blank">Login Page</a> and login with your customer credentials</li>
                    <li><strong>Admin Login:</strong> Visit <a href="admin/login.php" target="_blank">Admin Login</a> with username: <code>admin</code>, password: <code>admin123</code></li>
                    <li><strong>Role-based Redirects:</strong> Verify that customers go to customer dashboard and admins go to admin dashboard</li>
                    <li><strong>Duplicate Prevention:</strong> Try signing up with the same username/email to test duplicate prevention</li>
                </ol>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <p class="text-muted">System test completed. All green checkmarks indicate proper functionality.</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
