<?php
// DEBUGGING - Add at the very top
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ... rest of your code 
// SECURITY CHECK - Add this to the VERY TOP of the file
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// Include the database connection
require_once '../includes/db_connection.php'; // Adjust path if needed

// Initialize variables
$name = $description = $price = $quantity = $category = '';
$success_message = $error_message = '';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get form data and basic sanitization
    $name = trim($_POST['product_name']);
    $description = trim($_POST['product_description']);
    $price = trim($_POST['product_price']);
    $quantity = trim($_POST['product_quantity']);
    $category = trim($_POST['product_category']);

    // 2. Handle the uploaded file (Main Image)
    $targetDir = "../uploads/"; // Folder to save images. Create this folder!
    $fileName = basename($_FILES["product_image"]["name"]);
    // Create a unique filename to prevent overwrites
    $uniqueFileName = time() . '_' . uniqid() . '_' . $fileName;
    $targetFilePath = $targetDir . $uniqueFileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    // Check if image file is an actual image
    $check = getimagesize($_FILES["product_image"]["tmp_name"]);
    if($check === false) {
        $error_message = "File is not a valid image.";
    }
    // Check file size (e.g., 2MB limit)
    elseif ($_FILES["product_image"]["size"] > 2000000) {
        $error_message = "Sorry, your image is too large. Max 2MB allowed.";
    }
    // Allow certain file formats
    elseif(!in_array($fileType, ["jpg", "jpeg", "png", "gif"])) {
        $error_message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
    }
    // Try to upload the file and insert into database
    elseif (move_uploaded_file($_FILES["product_image"]["tmp_name"], $targetFilePath)) {
        // File uploaded successfully, now insert into database

        // Prepare an SQL INSERT statement (prevents SQL injection)
        $sql = "INSERT INTO products (name, description, price, quantity, category_name, image_path) 
                VALUES (:name, :description, :price, :quantity, :category, :image_path)";

        // Use a prepared statement for security
         $image_path_to_db = 'uploads/' . $uniqueFileName;
        if($stmt = $pdo->prepare($sql)){
            // Bind variables to the prepared statement as parameters
            $stmt->bindParam(":name", $name, PDO::PARAM_STR);
            $stmt->bindParam(":description", $description, PDO::PARAM_STR);
            $stmt->bindParam(":price", $price, PDO::PARAM_INT);
            $stmt->bindParam(":quantity", $quantity, PDO::PARAM_INT);
            $stmt->bindParam(":category", $category, PDO::PARAM_STR);
        //  $stmt->bindParam(":category_id", $category_id, PDO::PARAM_STR);
           
$stmt->bindParam(":image_path", $image_path_to_db, PDO::PARAM_STR); // Save the full relative path
            // Attempt to execute the prepared statement
            if($stmt->execute()){
                // Records created successfully
                $success_message = "Product was added successfully!";
                
                // === ACTIVITY LOGGING ADDED HERE ===
                // Log this activity
                if (function_exists('log_activity')) {
                    $product_id = $pdo->lastInsertId(); // Get the ID of the newly inserted product
                    log_activity('product_added', 'Added product: ' . $name, $_SESSION['user_id'] ?? 1, $product_id);
                }
                // === END ACTIVITY LOGGING ===
                
                // Clear the form fields
                $name = $description = $price = $quantity = $category = '';
            } else{
                $error_message = "Oops! Something went wrong. Please try again later.";
            }
            // Close statement
            unset($stmt);
        }
    } else {
        $error_message = "Sorry, there was an error uploading your file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product </title>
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
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="dashboard-card card">
                    <div class="card-header">
                        <h4 class="m-0"><i class="fas fa-plus-circle me-2"></i>Add New Product</h4>
                    </div>
                    <div class="card-body">

                        <!-- Show success/error messages -->
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success"><?php echo $success_message; ?></div>
                        <?php endif; ?>

                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                        <?php endif; ?>

                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="product-name" class="form-label">Product Name:</label>
                                    <input type="text" class="form-control" id="product-name" name="product_name" value="<?php echo $name; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="product-price" class="form-label">Price (KSH):</label>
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
                                        $cat_sql = "SELECT * FROM categories ORDER BY category_name";
                                        $cat_stmt = $pdo->prepare($cat_sql);
                                        $cat_stmt->execute();
                                        $categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
                                        
                                        foreach ($categories as $cat):
                                        ?>
                                            <option value="<?php echo $cat['category_name']; ?>" 
                                                 <?php echo ($category == $cat['category_name']) ? 'selected' : ''; ?>>
                                               <?php echo htmlspecialchars($cat['category_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="product-description" class="form-label">Description:</label>
                                <textarea class="form-control" id="product-description" name="product_description" rows="4" required><?php echo $description; ?></textarea>
                            </div>

                            <!-- UPDATED FILE INPUT SECTION -->
                            <div class="mb-3">
                                <label class="form-label">Product Image:</label>
                                
                                <div class="file-input-container">
                                    <!-- The actual file input (hidden) -->
                                    <input type="file" class="file-input" id="product-image" name="product_image" accept="image/*" required>
                                    
                                    <!-- The custom styled label that acts as the button -->
                                    <label for="product-image" class="file-input-label">
                                        <i class="fas fa-upload me-1"></i> Choose Image File
                                    </label>
                                    
                                    <!-- This will display the chosen file name -->
                                    <div id="file-name-display" class="file-name-display">No file chosen</div>
                                </div>
                                
                                <div class="form-text">Upload a product image (JPG, PNG, GIF - Max 2MB)</div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="view_products.php" class="btn btn-secondary me-md-2">
                                    <i class="fas fa-arrow-left me-1"></i> Cancel
                                </a>
                                <button type="submit" class="btn glow-button">
                                    <i class="fas fa-save me-1"></i> Add Product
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