<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

requireStaff();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$status = isset($_POST['status']) ? sanitize($_POST['status']) : '';
$amount_tendered = isset($_POST['amount_tendered']) ? (float)$_POST['amount_tendered'] : null;
$change_amount = isset($_POST['change_amount']) ? (float)$_POST['change_amount'] : null;

$valid_statuses = ['pending', 'processing', 'ready', 'completed', 'cancelled'];

if ($order_id <= 0 || !in_array($status, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid order ID or status']);
    exit;
}

try {
    if ($status === 'processing' && $amount_tendered !== null) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ?, amount_tendered = ?, change_amount = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$status, $amount_tendered, $change_amount, $order_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$status, $order_id]);
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Order status updated to: ' . ucfirst($status)
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to update order status']);
}
?>
