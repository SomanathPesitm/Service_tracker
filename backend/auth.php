<?php
// Send no-store headers on every session response, including redirects.
session_cache_limiter('nocache');
session_start(['use_strict_mode' => true, 'cookie_httponly' => true]);

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Check if user has specific role
function hasRole($role) {
    return isLoggedIn() && $_SESSION['user_role'] === $role;
}

// Check if user can access specific role pages
function requireRole($allowedRoles, $root = '') {
    if (!isLoggedIn()) {
        header('Location: ' . $root . 'login.php', true, 303);
        exit();
    }
    
    if (!in_array($_SESSION['user_role'], $allowedRoles)) {
        header('Location: ' . $root . 'index.html', true, 303);
        exit();
    }
}

// Login user
function loginUser($user) {
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['username'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['department_id'] = $user['department_id'] ?? null;
}

// Logout user
function logoutUser() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $options = session_get_cookie_params();
        unset($options['lifetime']);
        $options['expires'] = time() - 3600;
        setcookie(session_name(), '', $options);
    }
    session_destroy();
}

// Get current user info
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'username' => $_SESSION['user_name'],
        'email' => $_SESSION['user_email'],
        'role' => $_SESSION['user_role'],
        'department_id' => $_SESSION['department_id']
    ];
}

// Sanitize input
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
