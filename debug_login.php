<?php
/**
 * Debug Login System
 * Check database and create/reset admin user
 */

require_once 'config/db_config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Debug Login System</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #1a1a1a; color: #fff; }
        .success { color: #4ade80; }
        .error { color: #f87171; }
        .warning { color: #fbbf24; }
        .info { color: #60a5fa; }
        pre { background: #2a2a2a; padding: 15px; border-radius: 8px; overflow-x: auto; }
        .section { margin: 20px 0; padding: 15px; background: #2a2a2a; border-radius: 8px; }
        h2 { color: #f97316; }
        a { color: #f97316; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>";

echo "<h1>🔍 Debug Login System</h1>";

// Step 1: Check if database exists
echo "<div class='section'>";
echo "<h2>1. Database Connection</h2>";
if ($conn->connect_error) {
    echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
    exit;
} else {
    echo "<p class='success'>✓ Database connected successfully</p>";
    echo "<p class='info'>Database: " . $conn->query("SELECT DATABASE()")->fetch_row()[0] . "</p>";
}
echo "</div>";

// Step 2: Check if users table exists
echo "<div class='section'>";
echo "<h2>2. Users Table</h2>";
$tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
if ($tableCheck->num_rows === 0) {
    echo "<p class='error'>❌ Table 'users' does not exist!</p>";
    echo "<p class='warning'>⚠️ Please run database_schema.sql first</p>";
    echo "<p><a href='setup_database.php'>→ Run Database Setup</a></p>";
    exit;
} else {
    echo "<p class='success'>✓ Table 'users' exists</p>";
    
    // Show table structure
    $structure = $conn->query("DESCRIBE users");
    echo "<p class='info'>Table structure:</p>";
    echo "<pre>";
    while ($row = $structure->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
    echo "</pre>";
}
echo "</div>";

// Step 3: Check existing users
echo "<div class='section'>";
echo "<h2>3. Existing Users</h2>";
$users = $conn->query("SELECT id, username, nama_lengkap, role, created_at FROM users");
if ($users->num_rows === 0) {
    echo "<p class='warning'>⚠️ No users found in database</p>";
} else {
    echo "<p class='success'>✓ Found " . $users->num_rows . " user(s)</p>";
    echo "<pre>";
    while ($row = $users->fetch_assoc()) {
        echo "ID: " . $row['id'] . "\n";
        echo "Username: " . $row['username'] . "\n";
        echo "Name: " . $row['nama_lengkap'] . "\n";
        echo "Role: " . $row['role'] . "\n";
        echo "Created: " . $row['created_at'] . "\n";
        echo "---\n";
    }
    echo "</pre>";
}
echo "</div>";

// Step 4: Create/Reset Admin User
echo "<div class='section'>";
echo "<h2>4. Create/Reset Admin User</h2>";

if (isset($_GET['create_admin'])) {
    // Delete existing admin if exists
    $conn->query("DELETE FROM users WHERE username = 'admin'");
    
    // Create new admin
    $username = 'admin';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $nama_lengkap = 'Administrator';
    $role = 'admin';
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $username, $password, $nama_lengkap, $role);
    
    if ($stmt->execute()) {
        echo "<p class='success'>✓ Admin user created/reset successfully!</p>";
        echo "<p class='info'><strong>Username:</strong> admin</p>";
        echo "<p class='info'><strong>Password:</strong> admin123</p>";
        
        // Show the hash for verification
        echo "<p class='info'><strong>Password Hash:</strong></p>";
        echo "<pre>" . $password . "</pre>";
    } else {
        echo "<p class='error'>❌ Error: " . $conn->error . "</p>";
    }
    $stmt->close();
} else {
    echo "<p><a href='?create_admin=1' style='display: inline-block; padding: 10px 20px; background: #f97316; color: #000; border-radius: 8px; font-weight: bold;'>Create/Reset Admin User</a></p>";
}
echo "</div>";

// Step 5: Test Password Verification
echo "<div class='section'>";
echo "<h2>5. Test Password Verification</h2>";

if (isset($_GET['test_password'])) {
    $testPassword = $_GET['test_password'];
    
    $stmt = $conn->prepare("SELECT password FROM users WHERE username = 'admin'");
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $storedHash = $user['password'];
        
        echo "<p class='info'>Stored hash:</p>";
        echo "<pre>" . $storedHash . "</pre>";
        
        echo "<p class='info'>Testing password: <strong>" . htmlspecialchars($testPassword) . "</strong></p>";
        
        if (password_verify($testPassword, $storedHash)) {
            echo "<p class='success'>✓ Password verification SUCCESSFUL!</p>";
        } else {
            echo "<p class='error'>❌ Password verification FAILED!</p>";
        }
    } else {
        echo "<p class='error'>❌ Admin user not found</p>";
    }
    $stmt->close();
} else {
    echo "<form method='get'>";
    echo "<input type='text' name='test_password' placeholder='Enter password to test' style='padding: 8px; background: #1a1a1a; border: 1px solid #444; color: #fff; border-radius: 4px;'>";
    echo "<button type='submit' style='padding: 8px 16px; background: #f97316; color: #000; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;'>Test Password</button>";
    echo "</form>";
}
echo "</div>";

// Step 6: Quick Links
echo "<div class='section'>";
echo "<h2>6. Quick Links</h2>";
echo "<p><a href='login.php'>→ Go to Login Page</a></p>";
echo "<p><a href='create_admin.php'>→ Create Admin Script</a></p>";
echo "<p><a href='setup_database.php'>→ Setup Database</a></p>";
echo "</div>";

echo "</body></html>";

$conn->close();
?>
