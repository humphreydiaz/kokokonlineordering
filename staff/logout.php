<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect(SITE_URL . '/staff/login.php');
}

// Store role before destroying session
$wasAdmin = isAdmin();

// Logout
session_unset();
session_destroy();

// Redirect based on role
if ($wasAdmin) {
    redirect(SITE_URL . '/admin/login.php');
} else {
    redirect(SITE_URL . '/staff/login.php');
}
?>
