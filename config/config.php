<?php
/**
 * Application Configuration
 * KOKOK CHICKEN INASAL - Online Ordering System
 */

// Start output buffering to prevent host injection (for InfinityFree)
ob_start();

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once __DIR__ . '/database.php';

// Site Configuration - Auto-detect environment
define('SITE_NAME', 'KOKOK CHICKEN INASAL');

if ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1') {
    define('SITE_URL', 'http://localhost/kokokonlineordering');
} else {
    define('SITE_URL', 'https://' . $_SERVER['HTTP_HOST']);
}

define('SITE_EMAIL', 'admin@kokokchicken.com');

// Restaurant Information
define('RESTAURANT_NAME', 'KOKOK CHICKEN INASAL');
define('RESTAURANT_ADDRESS', '#13 Gen. Emilio Aguinaldo St., Poblacion, Malasiqui, Pangasinan');
define('RESTAURANT_PHONE', '09705527876');
define('RESTAURANT_EMAIL', 'info@kokokchicken.com');

// File Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/../uploads/menu/');
define('UPLOAD_URL', SITE_URL . '/uploads/menu/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Order Configuration
define('ORDER_PREFIX', 'KOK');
define('TAX_RATE', 0.00); // 0% tax, adjust if needed
define('CURRENCY_SYMBOL', '₱');

// Pagination
define('ITEMS_PER_PAGE', 12);
define('ORDERS_PER_PAGE', 20);

// Session timeout (in seconds) - 2 hours
define('SESSION_TIMEOUT', 7200);

// Error Reporting - Auto-detect environment
if ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
