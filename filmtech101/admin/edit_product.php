<?php
// SECURITY CHECK
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// Include the database connection
require_once '../includes/db_connection.php';

// Initialize variables
$name = $description = $price = $quantity = $category = $current_image = '';
$error_message = '';

// 1. GET THE EXISTING PRODUCT DATA
// Check if a product ID is provided in the URL (e.g., edit_product.php?id=5)
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No product ID specified.");
}
$product_id = $_GET['id'];

// Fetch the existing product data from the database
try {
    $sql = "SELECT name, description, price, quantity, category_id, image_path FROM products WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
    $stmt->execute();

    // Check if a product was found
    if ($stmt->rowCount() == 1) {
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        // Pre-fill the variables with existing data
        $name = $product['name'];
        $description = $product['description'];
        $price = $product['price'];
        $quantity = $product['quantity'];
        $category = $product['category_id'];
        $current_image = $product['image_path'];
    } else {
        die("Error: Product not found.");
    }
} catch (PDOException $e) {
    die("ERROR: Could not fetch product. " . $e->getMessage());
}

// 2. HANDLE THE FORM SUBMISSION (UPDATE THE DATABASE)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = trim($_POST['product_name']);
    $description = trim($_POST['product_description']);
    $price = trim($_POST['product_price']);
    $quantity = trim($_POST['product_quantity']);
    $category = trim($_POST['product_category']);

    // Handle the new image upload, if provided
    $new_image_path = $current_image; // Keep the old image by default

    if (!empty($_FILES["product_image"]["name"])) {
        // A new file was uploaded, process it
        $targetDir = "../uploads/";
        $fileName = basename($_FILES["product_image"]["name"]);
        $uniqueFileName = time() . '_' . uniqid() . '_' . $fileName;
        $targetFilePath = $targetDir . $uniqueFileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        // Check if it's a valid image
        $check = getimagesize($_FILES["product_image"]["tmp_name"]);
        if($check !== false && in_array($fileType, ["jpg", "jpeg", "png", "gif"]) && $_FILES["product_image"]["size"] <= 2000000) {
            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $targetFilePath)) {
                // New image uploaded successfully, update the path
                $new_image_path = $uniqueFileName;
                // Optional: Delete the old image file from the server
                if (!empty($current_image)) {
                    $old_file_path = $targetDir . $current_image;
                    if (file_exists($old_file_path)) {
                        unlink($old_file_path);
                    }
                }
            }
        }
    }

    // Update the database
    try {
        $sql = "UPDATE products SET name = :name, description = :description, price = :price, quantity = :quantity, category_id = :category, image_path = :image_path WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":name", $name, PDO::PARAM_STR);
        $stmt->bindParam(":description", $description, PDO::PARAM_STR);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":quantity", $quantity, PDO::PARAM_INT);
        $stmt->bindParam(":category", $category, PDO::PARAM_STR);
        $stmt->bindParam(":image_path", $new_image_path, PDO::PARAM_STR);
        $stmt->bindParam(":id", $product_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            // Log this activity
            if (function_exists('log_activity')) {
                log_activity('product_updated', 'Updated product: ' . $name, $_SESSION['user_id'] ?? 1, $product_id);
            }
            
            // Update successful! Redirect to the view products page.
            header("Location: view_products.php?message=updated");
            exit();
        }
    } catch (PDOException $e) {
        $error_message = "Error updating product: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - FILMTECH</title>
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
            <a class="navbar-brand console-title" href="dashboard.php">
                <i class="fas fa-terminal me-2"></i>FILMTECH
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Welcome, <span class="text-info"><?php echo $_SESSION['username']; ?></span></span>
                <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="dashboard-card card">
                    <div class="card-header">
                        <h4 class="m-0"><i class="fas fa-edit me-2"></i>Edit Product</h4>
                    </div>
                    <div class="card-body">

                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                        <?php endif; ?>

                        <form action="edit_product.php?id=<?php echo $product_id; ?>" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="product-name" class="form-label">Product Name:</label>
                                    <input type="text" class="form-control" id="product-name" name="product_name" value="<?php echo htmlspecialchars($name); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="product-price" class="form-label">Price ($):</label>
                                    <input type="number" class="form-control" id="product-price" name="product_price" step="0.01" min="0" value="<?php echo $price; ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="product-quantity" class="form-label">Stock Quantity:</label>
                                    <input type="number" class="form-control" id="product-quantity" name="product_quantity" step="1" min="0" value="<?php echo $quantity; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="product-category" class="form-label">Category:</label>
                                    <select class="form-control" id="product-category" name="product_category" required>
                                        <option value="">-- Select Category --</option>
                                        <?php
                                        // Fetch categories from database
                                        $cat_sql = "SELECT * FROM categories ORDER BY name";
                                        $cat_stmt = $pdo->prepare($cat_sql);
                                        $cat_stmt->execute();
                                        $categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
                                        
                                        foreach ($categories as $cat):
                                        ?>
                                            <option value="<?php echo $cat['id']; ?>" 
                                                    <?php echo ($category == $cat['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cat['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="product-description" class="form-label">Description:</label>
                                <textarea class="form-control" id="product-description" name="product_description" rows="4" required><?php echo htmlspecialchars($description); ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Current Image:</label><br>
                                <?php if (!empty($current_image)): ?>
                                    <img src="../uploads/<?php echo $current_image; ?>" alt="Current Image" class="current-image-preview"><br>
                                <?php else: ?>
                                    <p class="text-muted">No current image.</p>
                                <?php endif; ?>
                                
                                <div class="file-input-container mt-2">
                                    <input type="file" class="file-input" id="product-image" name="product_image" accept="image/*">
                                    <label for="product-image" class="file-input-label">
                                        <i class="fas fa-upload me-1"></i> Upload New Image
                                    </label>
                                    <div id="file-name-display" class="file-name-display">No file chosen</div>
                                </div>
                                <div class="form-text">Leave blank to keep current image (JPG, PNG, GIF - Max 2MB)</div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="view_products.php" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-arrow-left me-1"></i> Cancel
                                </a>
                                <button type="submit" class="btn glow-button">
                                    <i class="fas fa-save me-1"></i> Update Product
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & Popper.js Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <!-- JavaScript for file name display -->
    <script>
        // JavaScript to show the selected file name
        document.getElementById('product-image').addEventListener('change', function(e) {
            const fileNameDisplay = document.getElementById('file-name-display');
            if (this.files.length > 0) {
                // Show the file name
                fileNameDisplay.textContent = this.files[0].name;
                fileNameDisplay.style.color = '#00bfff'; // Accent blue color
            } else {
                // No file selected
                fileNameDisplay.textContent = 'No file chosen';
                fileNameDisplay.style.color = '#e6f1ff'; // Default text color
            }
        });
    </script>
</body>
</html>