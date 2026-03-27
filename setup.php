<?php
/**
 * Database Setup Script
 * Run this file once to create all tables and insert initial data
 */

// Database credentials
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'kokok_ordering_db';

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Connected to MySQL successfully<br><br>";
    
    // Read SQL file
    $sql_file = __DIR__ . '/kokokonlineordering.sql';
    $sql = file_get_contents($sql_file);
    
    // Execute SQL
    $pdo->exec($sql);
    
    echo "<div style='color: green; font-size: 20px; font-weight: bold;'>✓ Database setup completed successfully!</div><br>";
    echo "<div style='margin: 20px 0;'>";
    echo "✓ Database created: kokok_ordering_db<br>";
    echo "✓ All tables created<br>";
    echo "✓ Initial data inserted<br>";
    echo "✓ Admin user created (username: admin, password: admin123)<br>";
    echo "</div>";
    echo "<br><a href='index.php' style='padding: 10px 20px; background: #dc3545; color: white; text-decoration: none; border-radius: 5px;'>Go to Home Page</a>";
    
} catch (PDOException $e) {
    echo "<div style='color: red;'>Error: " . $e->getMessage() . "</div>";
}
?>
