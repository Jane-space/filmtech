<?php
// fix_users_table.php - Fix users table structure
include 'includes/config.php';

echo "<h2>Fixing Users Table Structure</h2>";

try {
    // Check if users table exists
    $check_table = $conn->query("SHOW TABLES LIKE 'users'");
    
    if ($check_table->num_rows == 0) {
        // Table doesn't exist, create it
        echo "<p>Creating users table...</p>";
        $create_table = "
            CREATE TABLE `users` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `username` varchar(100) NOT NULL UNIQUE,
                `email` varchar(255) NOT NULL UNIQUE,
                `password` varchar(255) NOT NULL,
                `first_name` varchar(100),
                `last_name` varchar(100),
                `role` enum('customer','admin') DEFAULT 'customer',
                `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
                `last_login` timestamp NULL,
                `is_active` tinyint(1) DEFAULT 1,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        ";
        
        if ($conn->query($create_table)) {
            echo "<p>✅ Users table created successfully!</p>";
        } else {
            echo "<p>❌ Error creating users table: " . $conn->error . "</p>";
        }
    } else {
        // Table exists, check and add missing columns
        echo "<p>Users table exists. Checking for missing columns...</p>";
        
        $describe = $conn->query("DESCRIBE users");
        $existing_columns = [];
        while ($row = $describe->fetch_assoc()) {
            $existing_columns[] = $row['Field'];
        }
        
        $required_columns = [
            'first_name' => "ADD COLUMN `first_name` varchar(100) AFTER `password`",
            'last_name' => "ADD COLUMN `last_name` varchar(100) AFTER `first_name`",
            'role' => "ADD COLUMN `role` enum('customer','admin') DEFAULT 'customer' AFTER `last_name`",
            'created_at' => "ADD COLUMN `created_at` timestamp DEFAULT CURRENT_TIMESTAMP AFTER `role`",
            'last_login' => "ADD COLUMN `last_login` timestamp NULL AFTER `created_at`",
            'is_active' => "ADD COLUMN `is_active` tinyint(1) DEFAULT 1 AFTER `last_login`"
        ];
        
        $columns_added = false;
        foreach ($required_columns as $column_name => $add_sql) {
            if (!in_array($column_name, $existing_columns)) {
                echo "<p>Adding missing column: $column_name</p>";
                $alter_sql = "ALTER TABLE users $add_sql";
                if ($conn->query($alter_sql)) {
                    echo "<p>✅ Added column: $column_name</p>";
                    $columns_added = true;
                } else {
                    echo "<p>❌ Error adding column $column_name: " . $conn->error . "</p>";
                }
            }
        }
        
        if (!$columns_added) {
            echo "<p>✅ All required columns already exist!</p>";
        }
    }
    
    // Create default admin user if none exists
    $check_admin = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
    $admin_count = $check_admin->fetch_assoc()['count'];
    
    if ($admin_count == 0) {
        echo "<p>Creating default admin user...</p>";
        $admin_username = 'admin';
        $admin_email = 'admin@filmtech.com';
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, first_name, last_name, role, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $first_name = 'Admin';
        $last_name = 'User';
        $role = 'admin';
        $is_active = 1;
        $stmt->bind_param("ssssssi", $admin_username, $admin_email, $admin_password, $first_name, $last_name, $role, $is_active);
        
        if ($stmt->execute()) {
            echo "<p>✅ Default admin user created (username: admin, password: admin123)</p>";
        } else {
            echo "<p>❌ Error creating admin user: " . $conn->error . "</p>";
        }
    } else {
        echo "<p>✅ Admin user already exists</p>";
    }
    
    // Show final table structure
    echo "<h3>Final Users Table Structure:</h3>";
    $describe = $conn->query("DESCRIBE users");
    if ($describe) {
        echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse;'>";
        echo "<tr style='background: #f0f0f0;'><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $describe->fetch_assoc()) {
            echo "<tr>";
            echo "<td><strong>" . $row['Field'] . "</strong></td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . ($row['Default'] ?: 'NULL') . "</td>";
            echo "<td>" . $row['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<hr>";
    echo "<h3>✅ Users table structure fixed!</h3>";
    echo "<p>You can now test the login and signup functionality:</p>";
    echo "<p><a href='client/login.php' style='background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🔐 Test Login</a> ";
    echo "<a href='client/signup.php' style='background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>👤 Test Signup</a> ";
    echo "<a href='test.php' style='background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>🧪 Back to Test Page</a></p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

$conn->close();
?>
