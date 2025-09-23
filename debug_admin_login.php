<?php
// debug_admin_login.php - Debug admin login process
include 'includes/config.php';

echo "<h2>Admin Login Debug</h2>";

// Test admin user exists and check details
$admin_check = $conn->query("SELECT * FROM users WHERE username = 'admin'");

if ($admin_check->num_rows > 0) {
    $admin_user = $admin_check->fetch_assoc();
    
    echo "<h3>✅ Admin User Found</h3>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    
    foreach ($admin_user as $key => $value) {
        echo "<tr>";
        echo "<td><strong>$key</strong></td>";
        if ($key === 'password') {
            echo "<td>[HIDDEN - Length: " . strlen($value) . "]</td>";
        } else {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    
    // Test password verification
    echo "<h3>Password Verification Test</h3>";
    $test_password = 'admin123';
    $password_valid = password_verify($test_password, $admin_user['password']);
    
    if ($password_valid) {
        echo "<p>✅ Password 'admin123' is VALID for admin user</p>";
    } else {
        echo "<p>❌ Password 'admin123' is INVALID for admin user</p>";
        echo "<p><strong>Attempting to fix...</strong></p>";
        
        // Reset admin password
        $new_password = password_hash('admin123', PASSWORD_DEFAULT);
        $update_query = "UPDATE users SET password = ? WHERE username = 'admin'";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("s", $new_password);
        
        if ($stmt->execute()) {
            echo "<p>✅ Admin password reset successfully</p>";
        } else {
            echo "<p>❌ Failed to reset admin password: " . $conn->error . "</p>";
        }
    }
    
    // Test admin login simulation
    echo "<h3>Login Process Simulation</h3>";
    $_SESSION['logged_in'] = true;
    $_SESSION['user_id'] = $admin_user['id'];
    $_SESSION['username'] = $admin_user['username'];
    $_SESSION['email'] = $admin_user['email'];
    $_SESSION['first_name'] = $admin_user['first_name'];
    $_SESSION['last_name'] = $admin_user['last_name'];
    $_SESSION['role'] = $admin_user['role'];
    
    echo "<p>✅ Session variables set:</p>";
    echo "<ul>";
    echo "<li>user_id: " . $_SESSION['user_id'] . "</li>";
    echo "<li>username: " . $_SESSION['username'] . "</li>";
    echo "<li>role: " . $_SESSION['role'] . "</li>";
    echo "</ul>";
    
    // Check admin dashboard accessibility
    echo "<h3>Dashboard Access Test</h3>";
    if (file_exists('admin/dashboard.php')) {
        echo "<p>✅ Dashboard file exists</p>";
        echo "<p><a href='admin/dashboard.php' target='_blank'>🔗 Test Dashboard Access</a></p>";
    } else {
        echo "<p>❌ Dashboard file missing</p>";
    }
    
} else {
    echo "<h3>❌ Admin User Not Found</h3>";
    echo "<p>Creating admin user...</p>";
    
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
        echo "<p>✅ Admin user created successfully</p>";
        echo "<p>Username: admin</p>";
        echo "<p>Password: admin123</p>";
    } else {
        echo "<p>❌ Failed to create admin user: " . $conn->error . "</p>";
    }
}

// Test the actual login process
echo "<h3>Actual Login Test</h3>";
echo "<form method='post' action='client/login.php'>";
echo "<p>Username: <input type='text' name='username' value='admin'></p>";
echo "<p>Password: <input type='password' name='password' value='admin123'></p>";
echo "<button type='submit'>Test Admin Login</button>";
echo "</form>";

echo "<hr>";
echo "<h3>Quick Actions</h3>";
echo "<p><a href='client/login.php'>🔐 Go to Login Page</a> | ";
echo "<a href='admin/login.php'>🛡️ Go to Admin Login</a> | ";
echo "<a href='test.php'>🧪 Back to Test Page</a></p>";

$conn->close();
?>
