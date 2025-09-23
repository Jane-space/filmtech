<?php
// includes/config.php - Database configuration and session management

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database connection details
define('DB_HOST', 'localhost');
define('DB_NAME', 'filmtech101'); // Your database name
define('DB_USER', 'root'); // Default username for many MySQL installations
define('DB_PASS', ''); // Empty password

// Create connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to UTF-8
    $conn->set_charset("utf8");
    
} catch (Exception $e) {
    // Display error message
    die("Database connection error: " . $e->getMessage());
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Base URL (important for links)
define('BASE_URL', 'http://localhost/filmtech101/');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Function to safely get GET parameters
function getGET($param, $default = '') {
    return isset($_GET[$param]) ? htmlspecialchars(trim($_GET[$param])) : $default;
}

// Function to safely get POST parameters
function getPOST($param, $default = '') {
    return isset($_POST[$param]) ? htmlspecialchars(trim($_POST[$param])) : $default;
}

// Function to redirect with message
function redirect($url, $message = '') {
    if (!empty($message)) {
        $_SESSION['flash_message'] = $message;
    }
    header("Location: $url");
    exit();
}

// Function to display flash messages
function displayFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return "<div class='alert alert-info alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
    }
    return '';
}

// Function to get product by ID
function getProductById($id, $conn) {
    $id = intval($id);
    $query = "SELECT p.*, c.name as category_name 
              FROM products p 
              LEFT JOIN categories c ON p.category_id = c.id 
              WHERE p.id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
    return $product;
}

// Function to get all categories
function getCategories($conn) {
    $query = "SELECT * FROM categories ORDER BY name";
    $result = $conn->query($query);
    $categories = [];
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
    return $categories; // Fixed: removed "update" that was causing the error
}

// Function to get featured products
function getFeaturedProducts($conn, $limit = 6) {
    // First check if featured column exists
    $check_column = $conn->query("SHOW COLUMNS FROM products LIKE 'featured'");
    $featured_column_exists = ($check_column->num_rows > 0);
    
    if ($featured_column_exists) {
        $query = "SELECT * FROM products WHERE featured = 1 LIMIT ?";
    } else {
        $query = "SELECT * FROM products LIMIT ?";
    }
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();
    return $products;
}
?>