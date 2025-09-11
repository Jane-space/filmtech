<?php
// SECURITY CHECK
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

// Include the database connection
require_once '../includes/db_connection.php';

// Check if a product ID is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: view_products.php?message=error_no_id");
    exit();
}
$product_id = $_GET['id'];

// First, get the product details for logging
try {
    $sql_select = "SELECT name, image_path FROM products WHERE id = :id";
    $stmt = $pdo->prepare($sql_select);
    $stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() == 1) {
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        $product_name = $product['name'];
        $image_path = $product['image_path'];

        // Now delete the product from the database
        $sql_delete = "DELETE FROM products WHERE id = :id";
        $stmt = $pdo->prepare($sql_delete);
        $stmt->bindParam(':id', $product_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            // === ACTIVITY LOGGING ADDED HERE ===
            // Log this activity
            if (function_exists('log_activity')) {
                log_activity('product_deleted', 'Deleted product: ' . $product_name, $_SESSION['user_id'] ?? 1, $product_id);
            }
            // === END ACTIVITY LOGGING ===
            
            // Product deleted from database successfully
            // Now delete the associated image file if it exists
            if (!empty($image_path)) {
                $file_path = "../uploads/" . $image_path;
                if (file_exists($file_path)) {
                    unlink($file_path); // Delete the file
                }
            }
            // Redirect with success message
            header("Location: view_products.php?message=deleted");
            exit();
        }
    } else {
        // Product not found
        header("Location: view_products.php?message=error_not_found");
        exit();
    }
} catch (PDOException $e) {
    die("ERROR: Could not delete product. " . $e->getMessage());
}
?>