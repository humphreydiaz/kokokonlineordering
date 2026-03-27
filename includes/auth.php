<?php
/**
 * Authentication and Authorization Functions
 */

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// Check if user is admin
function isAdmin() {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

// Check if user is staff
function isStaff() {
    return isLoggedIn() && $_SESSION['role'] === 'staff';
}

// Require login - redirect to login page if not logged in
function requireLogin($loginUrl = null) {
    if (!isLoggedIn()) {
        $loginUrl = $loginUrl ?? SITE_URL . '/staff/login.php';
        header('Location: ' . $loginUrl);
        exit;
    }
}

// Require admin role
function requireAdmin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/staff/login.php');
        exit;
    }
    
    if (!isAdmin()) {
        $_SESSION['error'] = 'Access denied. Admin privileges required.';
        header('Location: ' . SITE_URL . '/staff/index.php');
        exit;
    }
}

// Require staff or admin role
function requireStaff() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/staff/login.php');
        exit;
    }
    
    if (!isStaff() && !isAdmin()) {
        $_SESSION['error'] = 'Access denied. Staff privileges required.';
        header('Location: ' . SITE_URL . '/index.php');
        exit;
    }
}

// Login user
function loginUser($userId, $username, $role, $fullName) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $role;
    $_SESSION['full_name'] = $fullName;
    $_SESSION['last_activity'] = time();
}

// Logout user
function logoutUser() {
    session_unset();
    session_destroy();
    header('Location: ' . SITE_URL . '/staff/login.php');
    exit;
}

// Check session timeout (30 minutes)
function checkSessionTimeout($timeout = 1800) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        logoutUser();
    }
    $_SESSION['last_activity'] = time();
}

// Get current user info
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'role' => $_SESSION['role'],
        'full_name' => $_SESSION['full_name']
    ];
}
?>
