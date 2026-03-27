<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';

header('Content-Type: application/json');

requireStaff();

try {
    $counts = [
        'pending' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
        'processing' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'processing'")->fetchColumn(),
        'ready' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'ready'")->fetchColumn(),
        'completed' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'completed' AND DATE(created_at) = CURDATE()")->fetchColumn()
    ];
    
    echo json_encode([
        'success' => true,
        'counts' => $counts
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to fetch order counts']);
}
?>
