<?php
// setup_database.php - Create required database tables if they don't exist
include 'includes/config.php';

// Function to create tables if they don't exist
function createTablesIfNotExist($conn) {
    $tables = [];
    
    // Categories table
    $tables['categories'] = "
        CREATE TABLE IF NOT EXISTS `categories` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(255) NOT NULL,
            `description` text,
            `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ";
    
    // Products table
    $tables['products'] = "
        CREATE TABLE IF NOT EXISTS `products` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(255) NOT NULL,
            `description` text,
            `price` decimal(10,2) NOT NULL,
            `category_id` int(11),
            `image` varchar(255),
            `stock` int(11) DEFAULT 0,
            `featured` tinyint(1) DEFAULT 0,
            `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `category_id` (`category_id`),
            FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ";
    
    // Orders table
    $tables['orders'] = "
        CREATE TABLE IF NOT EXISTS `orders` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `first_name` varchar(100) NOT NULL,
            `last_name` varchar(100) NOT NULL,
            `email` varchar(255) NOT NULL,
            `phone` varchar(20) NOT NULL,
            `address` text NOT NULL,
            `city` varchar(100) NOT NULL,
            `zip` varchar(20) NOT NULL,
            `country` varchar(100) NOT NULL,
            `payment_method` varchar(50) NOT NULL,
            `total` decimal(10,2) NOT NULL,
            `status` varchar(50) DEFAULT 'pending',
            `mpesa_code` varchar(100),
            `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ";
    
    // Order items table
    $tables['order_items'] = "
        CREATE TABLE IF NOT EXISTS `order_items` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `order_id` int(11) NOT NULL,
            `product_id` int(11) NOT NULL,
            `product_name` varchar(255) NOT NULL,
            `quantity` int(11) NOT NULL,
            `price` decimal(10,2) NOT NULL,
            PRIMARY KEY (`id`),
            KEY `order_id` (`order_id`),
            FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    ";
    
    // Users table for authentication
    $tables['users'] = "
        CREATE TABLE IF NOT EXISTS `users` (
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
    
    // Execute table creation queries
    foreach ($tables as $table_name => $query) {
        if ($conn->query($query) === TRUE) {
            echo "Table '$table_name' created successfully or already exists.<br>";
        } else {
            echo "Error creating table '$table_name': " . $conn->error . "<br>";
        }
    }
    
    // Insert sample categories if none exist
    $check_categories = $conn->query("SELECT COUNT(*) as count FROM categories");
    $category_count = $check_categories->fetch_assoc()['count'];
    
    if ($category_count == 0) {
        $sample_categories = [
            ['Laptops', 'High-performance laptops for work and gaming'],
            ['Desktops', 'Robust desktop computers for office and home'],
            ['Monitors', 'High-definition monitors and displays'],
            ['Accessories', 'Computer accessories and peripherals'],
            ['UPS Units', 'Uninterruptible Power Supply systems'],
            ['Networking', 'Network equipment and accessories']
        ];
        
        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        foreach ($sample_categories as $category) {
            $stmt->bind_param("ss", $category[0], $category[1]);
            $stmt->execute();
        }
        echo "Sample categories inserted successfully.<br>";
    }
    
    // Insert sample products if none exist
    $check_products = $conn->query("SELECT COUNT(*) as count FROM products");
    $product_count = $check_products->fetch_assoc()['count'];
    
    if ($product_count == 0) {
        $sample_products = [
            ['Dell Inspiron 15 3000', 'Reliable laptop for everyday computing tasks', 599.99, 1, 'laptop1.jpg', 10, 1],
            ['HP Pavilion Gaming Desktop', 'High-performance desktop for gaming and work', 899.99, 2, 'desktop1.jpg', 5, 1],
            ['LG 24" Full HD Monitor', '24-inch Full HD IPS monitor with excellent color accuracy', 199.99, 3, 'monitor1.jpg', 15, 0],
            ['Logitech MX Master 3 Mouse', 'Advanced wireless mouse with precision tracking', 99.99, 4, 'mouse1.jpg', 20, 1],
            ['APC Back-UPS 600VA', 'Reliable UPS for home and small office protection', 79.99, 5, 'ups1.jpg', 8, 0],
            ['TP-Link AC1750 Router', 'High-speed wireless router for home networks', 89.99, 6, 'router1.jpg', 12, 1]
        ];
        
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id, image, stock, featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($sample_products as $product) {
            $stmt->bind_param("ssdisii", $product[0], $product[1], $product[2], $product[3], $product[4], $product[5], $product[6]);
            $stmt->execute();
        }
        echo "Sample products inserted successfully.<br>";
    }
    
    // Insert default admin user if none exists
    $check_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
    $admin_count = $check_users->fetch_assoc()['count'];
    
    if ($admin_count == 0) {
        // Create default admin user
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
            echo "Default admin user created successfully (username: admin, password: admin123).<br>";
        } else {
            echo "Error creating default admin user: " . $conn->error . "<br>";
        }
    }
}

try {
    createTablesIfNotExist($conn);
    echo "<h2>Database setup completed successfully!</h2>";
    echo "<p><a href='client/index.php'>Go to website</a> | <a href='client/about.php'>View About Page</a> | <a href='client/checkout.php'>Test Checkout</a></p>";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

$conn->close();
?>
