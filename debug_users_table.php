<?php
// debug_users_table.php - Check users table structure
include 'includes/config.php';

echo "<h2>Debugging Users Table Structure</h2>";

// Check if users table exists
$check_table = $conn->query("SHOW TABLES LIKE 'users'");
if ($check_table->num_rows == 0) {
    echo "<p><strong>❌ Users table does not exist!</strong></p>";
    echo "<p>Please run the <a href='setup_database.php'>database setup script</a> to create all required tables.</p>";
} else {
    echo "<p><strong>✅ Users table exists</strong></p>";
    
    // Show table structure
    echo "<h3>Current Users Table Structure:</h3>";
    $describe = $conn->query("DESCRIBE users");
    if ($describe) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $describe->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . $row['Key'] . "</td>";
            echo "<td>" . $row['Default'] . "</td>";
            echo "<td>" . $row['Extra'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    // Show existing users
    echo "<h3>Existing Users:</h3>";
    $users = $conn->query("SELECT * FROM users");
    if ($users && $users->num_rows > 0) {
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        echo "<tr>";
        $first_row = true;
        while ($row = $users->fetch_assoc()) {
            if ($first_row) {
                // Show headers
                echo "<tr>";
                foreach (array_keys($row) as $header) {
                    echo "<th>" . htmlspecialchars($header) . "</th>";
                }
                echo "</tr>";
                $first_row = false;
            }
            echo "<tr>";
            foreach ($row as $key => $value) {
                if ($key === 'password') {
                    echo "<td>[HIDDEN]</td>";
                } else {
                    echo "<td>" . htmlspecialchars($value) . "</td>";
                }
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found in the table.</p>";
    }
}

echo "<hr>";
echo "<h3>Required Table Structure:</h3>";
echo "<p>The users table should have these columns:</p>";
echo "<ul>";
echo "<li>id - Primary key</li>";
echo "<li>username - Unique username</li>";
echo "<li>email - User email</li>";
echo "<li>password - Hashed password</li>";
echo "<li>first_name - User's first name</li>";
echo "<li>last_name - User's last name</li>";
echo "<li>role - User role (customer/admin)</li>";
echo "<li>created_at - Creation timestamp</li>";
echo "<li>last_login - Last login timestamp</li>";
echo "<li>is_active - Active status</li>";
echo "</ul>";

echo "<p><a href='setup_database.php'>🔧 Run Database Setup</a> | <a href='test.php'>🧪 Back to Test Page</a></p>";

$conn->close();
?>
