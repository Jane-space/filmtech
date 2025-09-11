<?php
// SECURITY CHECK
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// Include the database connection
require_once '../includes/db_connection.php';

// Prepare a SELECT SQL query to get all products with category names
$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute();

// Fetch all the products as an associative array
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View All Products - Admin</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <!-- Our Custom Admin CSS -->
    <link rel="stylesheet" href="css/admin-style.css">
</head>
<body>
    <!-- Navigation Bar with FILMTECH Logo -->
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

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-boxes me-2"></i>Product Inventory</h2>
            <a href="add_product.php" class="btn" style="background: linear-gradient(45deg, #1e90ff, #00bfff); color: white;">
                <i class="fas fa-plus-circle me-1"></i> Add New
            </a>
        </div>

        <?php if (count($products) > 0): ?>
            <div class="table-responsive tech-table">
                <table class="table table-hover table-dark mb-0">
                    <thead>
                        <tr>
                            <th><i class="fas fa-hashtag"></i> ID</th>
                            <th><i class="fas fa-image"></i> Image</th>
                            <th><i class="fas fa-tag"></i> Name</th>
                            <th><i class="fas fa-dollar-sign"></i> Price</th>
                            <th><i class="fas fa-database"></i> Stock</th>
                            <th><i class="fas fa-folder"></i> Category</th>
                            <th><i class="fas fa-calendar"></i> Added</th>
                            <th><i class="fas fa-cogs"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>#<?php echo $product['id']; ?></td>
                                <td>
                                    <?php if (!empty($product['image_path'])): ?>
                                        <img src="../uploads/<?php echo $product['image_path']; ?>" alt="Product Image" class="product-img">
                                    <?php else: ?>
                                        <span class="text-muted">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td>KSH <?php echo number_format($product['price'], 2); ?></td>
                                <td>
                                    <span class="<?php echo ($product['quantity'] > 0) ? 'text-success' : 'text-danger'; ?>">
                                        <?php echo $product['quantity']; ?>
                                    </span>
                                </td>
                                <td><?php echo !empty($product['category_name']) ? htmlspecialchars($product['category_name']) : 'Uncategorized'; ?></td>
                                <td><?php echo date('M j, Y', strtotime($product['created_at'])); ?></td>
                                <td>
                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-tech btn-edit me-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn btn-tech btn-delete" onclick="return confirm('Delete this product permanently?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>No products found. <a href="add_product.php" class="alert-link">Add your first product!</a>
            </div>
        <?php endif; ?>
        
        <div class="mt-3">
            <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Back to Dashboard</a>
        </div>
    </div>

    <!-- Bootstrap & Popper.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>