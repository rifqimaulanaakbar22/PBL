<?php
/**
 * Authentication Helper Functions
 * Secure session-based authentication system
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * Require authentication - redirect to login if not logged in
 * @param string $redirectUrl - URL to redirect after login
 */
function requireAuth($redirectUrl = '') {
    if (!isLoggedIn()) {
        // Store intended URL for redirect after login
        if (!empty($redirectUrl)) {
            $_SESSION['redirect_after_login'] = $redirectUrl;
        } else {
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        }
        
        header('Location: /webpbl/login.php');
        exit;
    }
}

/**
 * Get current logged in user data
 * @return array|null
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'nama_lengkap' => $_SESSION['nama_lengkap'],
        'role' => $_SESSION['role']
    ];
}

/**
 * Check if user has specific role
 * @param string $role
 * @return bool
 */
function hasRole($role) {
    if (!isLoggedIn()) {
        return false;
    }
    
    return $_SESSION['role'] === $role;
}

/**
 * Require specific role - redirect if user doesn't have role
 * @param string $role
 */
function requireRole($role) {
    requireAuth();
    
    if (!hasRole($role)) {
        header('Location: /webpbl/index.php?error=unauthorized');
        exit;
    }
}

/**
 * Login user
 * @param mysqli $conn
 * @param string $username
 * @param string $password
 * @return array - ['success' => bool, 'error' => string|null]
 */
function loginUser($conn, $username, $password) {
    // Validate input
    if (empty($username) || empty($password)) {
        return [
            'success' => false,
            'error' => 'Username dan password harus diisi'
        ];
    }
    
    // Get user from database
    $stmt = $conn->prepare("SELECT id, username, password, nama_lengkap, role FROM users WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        return [
            'success' => false,
            'error' => 'Username atau password salah'
        ];
    }
    
    $user = $result->fetch_assoc();
    $stmt->close();
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        return [
            'success' => false,
            'error' => 'Username atau password salah'
        ];
    }
    
    // Set session data
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['login_time'] = time();
    
    // Regenerate session ID for security
    session_regenerate_id(true);
    
    return [
        'success' => true,
        'error' => null
    ];
}

/**
 * Logout user
 */
function logoutUser() {
    // Unset all session variables
    $_SESSION = array();
    
    // Destroy session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Destroy session
    session_destroy();
    
    // Redirect to login
    header('Location: /webpbl/login.php?logout=success');
    exit;
}

/**
 * Get user's display name
 * @return string
 */
function getUserDisplayName() {
    if (!isLoggedIn()) {
        return 'Guest';
    }
    
    return $_SESSION['nama_lengkap'] ?? $_SESSION['username'];
}

/**
 * Check session timeout (optional - 30 minutes)
 * @param int $timeout - Timeout in seconds (default: 1800 = 30 minutes)
 * @return bool - true if timed out
 */
function checkSessionTimeout($timeout = 1800) {
    if (!isLoggedIn()) {
        return false;
    }
    
    if (isset($_SESSION['login_time'])) {
        $elapsed = time() - $_SESSION['login_time'];
        
        if ($elapsed > $timeout) {
            logoutUser();
            return true;
        }
        
        // Update last activity time
        $_SESSION['login_time'] = time();
    }
    
    return false;
}
