<?php
/**
 * Database Configuration
 * KOKOK CHICKEN INASAL - Online Ordering System
 */

// Set PHP timezone to Philippine Time
date_default_timezone_set('Asia/Manila');

// Auto-detect environment for database credentials
if ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1') {
    // Local development
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'kokok_ordering_db');
    define('DB_USER', 'root');
    define('DB_PASS', '');
} else {
    // InfinityFree production
    define('DB_HOST', 'sql213.infinityfree.com');       // Replace with your actual IF SQL host
    define('DB_NAME', 'if0_XXXXXXX_kokok_ordering_db'); // Replace with your actual IF DB name
    define('DB_USER', 'if0_XXXXXXX');                   // Replace with your actual IF username
    define('DB_PASS', 'your_actual_password');           // Replace with your actual IF password
}

define('DB_CHARSET', 'utf8mb4');

// Create database connection
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    
    // Set MySQL session timezone to Philippine Time (UTC+8)
    $pdo->exec("SET time_zone = '+08:00'");
    
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
