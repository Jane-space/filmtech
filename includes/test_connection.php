<?php
// test_connection.php - Test database connection
$host = 'localhost';
$dbname = 'filmtech_101';
$user = 'root';
$pass = '';

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    echo "Database connection successful!<br>";
    
    // Test if products table exists
    $result = $conn->query("SHOW TABLES LIKE 'products'");
    if ($result->num_rows > 0) {
        echo "Products table exists.<br>";
        
        // Count products
        $count_result = $conn->query("SELECT COUNT(*) as count FROM products");
        $count = $count_result->fetch_assoc()['count'];
        echo "Number of products: " . $count . "<br>";
    } else {
        echo "Products table does not exist.<br>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
?>