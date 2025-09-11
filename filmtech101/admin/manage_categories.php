<?php
// SECURITY CHECK
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../includes/db_connection.php';

$success_message = $error_message = '';
$category_name = $category_description = '';

// Handle form submission for adding new category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);
    $category_description = trim($_POST['category_description']);

    try {
        $sql = "INSERT INTO categories (name, description) VALUES (:name, :description)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":name", $category_name, PDO::PARAM_STR);
        $stmt->bindParam(":description", $category_description, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $success_message = "Category added successfully!";
            $category_name = $category_description = '';
            
            // Log activity
            if (function_exists('log_activity')) {
                log_activity('category_added', 'Added category: ' . $category_name, $_SESSION['user_id'] ?? 1);
            }
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry error
            $error_message = "Category name already exists!";
        } else {
            $error_message = "Error adding category: " . $e->getMessage();
        }
    }
}

// Handle category deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    try {
        // Check if category is used by any products
        $check_sql = "SELECT COUNT(*) FROM products WHERE category_id = :id";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->bindParam(":id", $delete_id, PDO::PARAM_INT);
        $check_stmt->execute();
        $product_count = $check_stmt->fetchColumn();
        
        if ($product_count > 0) {
            $error_message = "Cannot delete category: It is used by $product_count product(s).";
        } else {
            $delete_sql = "DELETE FROM categories WHERE id = :id";
            $delete_stmt = $pdo->prepare($delete_sql);
            $delete_stmt->bindParam(":id", $delete_id, PDO::PARAM_INT);
            
            if ($delete_stmt->execute()) {
                $success_message = "Category deleted successfully!";
                
                // Log activity
                if (function_exists('log_activity')) {
                    log_activity('category_deleted', 'Deleted category ID: ' . $delete_id, $_SESSION['user_id'] ?? 1);
                }
            }
        }
    } catch (PDOException $e) {
        $error_message = "Error deleting category: " . $e->getMessage();
    }
}

// Get all categories
$categories_sql = "SELECT * FROM categories ORDER BY name";
$categories_stmt = $pdo->prepare($categories_sql);
$categories_stmt->execute();
$categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - FILMTECH</title>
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
    <!-- Navigation Bar -->
    <nav class="navbar tech-nav navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand console-title d-flex align-items-center" href="dashboard.php">
                <?php if (file_exists('images/logo.png')): ?>
                    <img src="images/logo.png" alt="FILM TECH ENTERPRISES" class="navbar-logo me-2">
                    <div class="text-logo">
                        FILMTECH
                        <span class="text-logo-small">ENTERPRISES</span>
                    </div>
                <?php else: ?>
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

    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <div class="dashboard-card card">
                    <div class="card-header">
                        <h4 class="m-0"><i class="fas fa-plus-circle me-2"></i>Add New Category</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success"><?php echo $success_message; ?></div>
                        <?php endif; ?>
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                                <label for="category_name" class="form-label">Category Name:</label>
                                <input type="text" class="form-control" id="category_name" name="category_name" value="<?php echo $category_name; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="category_description" class="form-label">Description:</label>
                                <textarea class="form-control" id="category_description" name="category_description" rows="3"><?php echo $category_description; ?></textarea>
                            </div>
                            <button type="submit" name="add_category" class="btn glow-button">
                                <i class="fas fa-save me-1"></i> Add Category
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="dashboard-card card">
                    <div class="card-header">
                        <h4 class="m-0"><i class="fas fa-list me-2"></i>Existing Categories</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($categories)): ?>
                            <div class="list-group">
                                <?php foreach ($categories as $category): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><?php echo htmlspecialchars($category['name']); ?></strong>
                                            <?php if (!empty($category['description'])): ?>
                                                <br><small class="text-muted"><?php echo htmlspecialchars($category['description']); ?></small>
                                            <?php endif; ?>
                                        </div>
                                        <a href="manage_categories.php?delete_id=<?php echo $category['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete this category?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No categories found. Add your first category!</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Bootstrap & Popper.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>