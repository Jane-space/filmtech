<?php
session_start();
// Check for both old and new session variable names for compatibility
if ((!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) && 
    (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true)) {
    header("Location: login.php");
    exit();
}

// Also check if user has admin role
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Include database connection for real stats
require_once '../includes/config.php';

// Get real statistics using mysqli
$product_result = $conn->query("SELECT COUNT(*) as count FROM products");
$total_products = $product_result ? $product_result->fetch_assoc()['count'] : 0;

// Get user count from users table
$user_result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'customer'");
$total_customers = $user_result ? $user_result->fetch_assoc()['count'] : 0;

// For now, using placeholder for orders until you create that table
$total_orders = 18; // Placeholder - you'll replace this later

// Get recent activities using mysqli
$activities_sql = "SELECT * FROM activities ORDER BY created_at DESC LIMIT 5";
$activities_result = $conn->query($activities_sql);
$recent_activities = [];
if ($activities_result && $activities_result->num_rows > 0) {
    while ($row = $activities_result->fetch_assoc()) {
        $recent_activities[] = $row;
    }
}

// Function to format activity text
function format_activity($activity) {
    $icons = [
        'product_added' => 'fa-plus-circle text-success',
        'product_updated' => 'fa-edit text-warning',
        'product_deleted' => 'fa-trash text-danger',
        'order_received' => 'fa-shopping-cart text-info',
        'user_login' => 'fa-sign-in-alt text-primary'
    ];
    
    $icon = $icons[$activity['activity_type']] ?? 'fa-circle text-secondary';
    
    return [
        'icon' => $icon,
        'text' => $activity['description'],
        'time' => time_ago($activity['created_at'])
    ];
}

// Function to show time ago
function time_ago($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 2592000) return floor($diff / 86400) . ' days ago';
    return date('M j, Y', $time);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FILMTECH</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Roboto+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <!-- Our Custom Admin CSS -->
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body>
    <!-- Animated Tech Background -->
    <div class="tech-background">
        <div class="tech-element laptop" style="top: 10%; left: 5%;"></div>
        <div class="tech-element keyboard" style="top: 70%; right: 10%;"></div>
        <div class="tech-element server" style="bottom: 15%; left: 20%;"></div>
        <div class="tech-element code" style="top: 25%; right: 25%;"></div>
        <div class="tech-element laptop" style="bottom: 25%; right: 15%;"></div>
    </div>

    <!-- Navigation Bar -->
    <nav class="navbar tech-nav navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand console-title d-flex align-items-center" href="dashboard.php">
                <?php if (file_exists('images/logo.png')): ?>
                    <!-- If you have a logo image -->
                    <img src="images/logo.png" alt="FILM TECH ENTERPRISES" class="navbar-logo me-2">
                    <div class="text-logo">
                        FILMTECH
                        <span class="text-logo-small">ENTERPRISES</span>
                    </div>
                <?php else: ?>
                    <!-- Text-based logo fallback -->
                    <div class="text-logo">
                        FILM TECH
                        <span class="text-logo-small">ENTERPRISES</span>
                    </div>
                <?php endif; ?>
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <span class="text-info"><?php echo $_SESSION['username']; ?></span></span>
                <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="dashboard-container">
        <div class="container my-5">
            <div class="dashboard-content">
                <div class="row mb-4">
                    <div class="col">
                        <h1 class="console-title animated-gradient"><i class="fas fa-rocket me-2"></i>SYSTEM DASHBOARD</h1>
                        <p class="text-muted">Monitor and manage your store operations in real-time</p>
                    </div>
                </div>

                <!-- Stats Cards Row -->
                <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
                    <div class="col">
                        <div class="stat-card card h-100 text-center p-3">
                            <div class="card-body">
                                <i class="fas fa-box-open fa-3x mb-3 text-primary"></i>
                                <h3 class="stat-number glow-text"><?php echo $total_products; ?></h3>
                                <p class="card-text">TOTAL PRODUCTS</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="stat-card card h-100 text-center p-3">
                            <div class="card-body">
                                <i class="fas fa-shopping-cart fa-3x mb-3 text-success"></i>
                                <h3 class="stat-number glow-text"><?php echo $total_orders; ?></h3>
                                <p class="card-text">PENDING ORDERS</p>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="stat-card card h-100 text-center p-3">
                            <div class="card-body">
                                <i class="fas fa-users fa-3x mb-3 text-warning"></i>
                                <h3 class="stat-number glow-text"><?php echo $total_customers; ?></h3>
                                <p class="card-text">TOTAL CUSTOMERS</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row">
                    <div class="col-12 mb-4">
                        <h3><i class="fas fa-bolt me-2"></i>QUICK ACTIONS</h3>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="add_product.php" class="quick-action-btn btn w-100 d-flex align-items-center justify-content-center">
                            <i class="fas fa-plus-circle me-2"></i> ADD PRODUCT
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="view_products.php" class="quick-action-btn btn w-100 d-flex align-items-center justify-content-center">
                            <i class="fas fa-list me-2"></i> MANAGE PRODUCTS
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="manage_categories.php" class="quick-action-btn btn w-100 d-flex align-items-center justify-content-center">
                            <i class="fas fa-tags me-2"></i> MANAGE CATEGORIES
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="#" class="quick-action-btn btn w-100 d-flex align-items-center justify-content-center">
                            <i class="fas fa-chart-bar me-2"></i> VIEW REPORTS
                        </a>
                    </div>
                </div>

                <!-- Recent Activity Feed -->
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="stat-card card">
                            <div class="card-header">
                                <h5 class="m-0"><i class="fas fa-history me-2"></i>RECENT ACTIVITY</h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($recent_activities)): ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($recent_activities as $activity): 
                                            $formatted = format_activity($activity);
                                        ?>
                                            <div class="activity-item">
                                                <i class="fas <?php echo $formatted['icon']; ?> me-2"></i>
                                                <span><?php echo $formatted['text']; ?></span>
                                                <small class="text-muted ms-2"><?php echo $formatted['time']; ?></small>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <p class="text-muted">No recent activity</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- Close dashboard-content -->
        </div> <!-- Close container -->
    </div> <!-- Close dashboard-container -->

    <!-- Bootstrap & Popper.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <!-- Background Animation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const techElements = document.querySelectorAll('.tech-element');
            
            function animateElements() {
                techElements.forEach(element => {
                    // Random movement
                    const randomX = (Math.random() - 0.5) * 40;
                    const randomY = (Math.random() - 0.5) * 40;
                    const randomOpacity = 0.05 + Math.random() * 0.1;
                    
                    element.style.transform = `translate(${randomX}px, ${randomY}px)`;
                    element.style.opacity = randomOpacity;
                });
            }
            
            // Animate every 3 seconds
            setInterval(animateElements, 3000);
            // Initial animation
            setTimeout(animateElements, 500);
        });
    </script>
</body>
</html>