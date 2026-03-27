<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

requireAdmin();

header('Content-Type: application/json');

try {
    // Total orders
    $total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    
    // Pending orders
    $pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
    
    // Today's revenue
    $today_revenue = $pdo->query("
        SELECT COALESCE(SUM(total_amount), 0) 
        FROM orders 
        WHERE DATE(created_at) = CURDATE() 
        AND status != 'cancelled'
    ")->fetchColumn();
    
    // Total customers today (including guests)
    $total_customers = $pdo->query("SELECT COUNT(DISTINCT id) FROM orders WHERE DATE(created_at) = CURDATE() AND customer_name IS NOT NULL AND customer_name != ''")->fetchColumn();
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_orders' => $total_orders,
            'pending_orders' => $pending_orders,
            'today_revenue' => number_format($today_revenue, 2),
            'total_customers' => $total_customers
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch statistics'
    ]);
}
