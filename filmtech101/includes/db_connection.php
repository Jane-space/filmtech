<?php
// Database configuration
$host = 'localhost'; // Server is on the same machine
$dbname = 'filmtech101'; // Change this to your database name
$username = 'root';   // Default XAMPP username
$password = '';       // Default XAMPP password is empty

// Try to connect to the database
try {
    // Create a PDO instance (the modern, secure way to connect)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Set the PDO error mode to exception (so we can use try/catch)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Optional: Confirm connection (you can comment this out later)
    // echo "Database connection successful!";
    
} catch(PDOException $e) {
    // If connection fails, show a user-friendly message and the specific error
    die("ERROR: Could not connect to the database. " . $e->getMessage());
}

// Function to log activities
function log_activity($activity_type, $description, $user_id = null, $related_id = null) {
    global $pdo;
    
    try {
        $sql = "INSERT INTO activities (activity_type, description, user_id, related_id) 
                VALUES (:activity_type, :description, :user_id, :related_id)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":activity_type", $activity_type, PDO::PARAM_STR);
        $stmt->bindParam(":description", $description, PDO::PARAM_STR);
        $stmt->bindParam(":user_id", $user_id, PDO::PARAM_INT);
        $stmt->bindParam(":related_id", $related_id, PDO::PARAM_INT);
        
        return $stmt->execute();
    } catch (PDOException $e) {
        error_log("Activity log error: " . $e->getMessage());
        return false;
    }
}
?>