<?php
/**
 * Quick Fix - Create Admin User
 * This will delete and recreate admin user with correct password
 */

require_once 'config/db_config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Fix - Create Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: #fff;
            padding: 40px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: rgba(42, 42, 42, 0.8);
            padding: 40px;
            border-radius: 16px;
            max-width: 600px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        h1 { color: #f97316; margin-bottom: 20px; }
        .success { 
            background: rgba(74, 222, 128, 0.1);
            border: 2px solid #4ade80;
            color: #4ade80;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .error {
            background: rgba(248, 113, 113, 0.1);
            border: 2px solid #f87171;
            color: #f87171;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .info {
            background: rgba(96, 165, 250, 0.1);
            border: 2px solid #60a5fa;
            color: #60a5fa;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .credentials {
            background: #1a1a1a;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .credentials p {
            margin: 10px 0;
            font-size: 16px;
        }
        .credentials strong {
            color: #f97316;
            font-family: monospace;
            font-size: 18px;
        }
        a {
            display: inline-block;
            background: #f97316;
            color: #000;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
            transition: all 0.3s;
        }
        a:hover {
            background: #ea580c;
            transform: translateY(-2px);
        }
        code {
            background: #1a1a1a;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Quick Fix - Create Admin User</h1>
        
        <?php
        // Check if users table exists
        $tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
        
        if ($tableCheck->num_rows === 0) {
            echo '<div class="error">';
            echo '<h3>❌ Error: Table "users" tidak ditemukan</h3>';
            echo '<p>Silakan jalankan <code>database_schema.sql</code> terlebih dahulu.</p>';
            echo '</div>';
            echo '<a href="setup_database.php">Setup Database</a>';
        } else {
            // Delete existing admin user
            $conn->query("DELETE FROM users WHERE username = 'admin'");
            
            // Create new admin user with correct password
            $username = 'admin';
            $password = password_hash('admin123', PASSWORD_DEFAULT);
            $nama_lengkap = 'Administrator';
            $role = 'admin';
            
            $stmt = $conn->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('ssss', $username, $password, $nama_lengkap, $role);
            
            if ($stmt->execute()) {
                echo '<div class="success">';
                echo '<h3>✅ Admin User Berhasil Dibuat!</h3>';
                echo '<p>User admin telah dibuat dengan password yang benar.</p>';
                echo '</div>';
                
                echo '<div class="credentials">';
                echo '<h3>📋 Credentials:</h3>';
                echo '<p><strong>Username:</strong> <code>admin</code></p>';
                echo '<p><strong>Password:</strong> <code>admin123</code></p>';
                echo '</div>';
                
                echo '<div class="info">';
                echo '<h3>ℹ️ Informasi:</h3>';
                echo '<p>Password telah di-hash dengan bcrypt untuk keamanan.</p>';
                echo '<p>Hash: <code style="font-size: 11px; word-break: break-all;">' . htmlspecialchars($password) . '</code></p>';
                echo '</div>';
                
                // Verify the password works
                if (password_verify('admin123', $password)) {
                    echo '<div class="success">';
                    echo '<h3>✅ Password Verification Test: PASSED</h3>';
                    echo '<p>Password "admin123" berhasil diverifikasi dengan hash yang tersimpan.</p>';
                    echo '</div>';
                }
                
                echo '<a href="login.php">🔐 Go to Login Page</a>';
                
            } else {
                echo '<div class="error">';
                echo '<h3>❌ Error</h3>';
                echo '<p>' . $conn->error . '</p>';
                echo '</div>';
            }
            
            $stmt->close();
        }
        
        $conn->close();
        ?>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #444;">
            <p style="color: #888; font-size: 14px;">
                Jika masih ada masalah, gunakan <a href="debug_login.php" style="display: inline; padding: 4px 8px; font-size: 14px;">Debug Tool</a>
            </p>
        </div>
    </div>
</body>
</html>
