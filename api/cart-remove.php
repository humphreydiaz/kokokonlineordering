<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;

if ($item_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid item ID']);
    exit;
}

if (!isset($_SESSION['cart'][$item_id])) {
    echo json_encode(['success' => false, 'message' => 'Item not in cart']);
    exit;
}

// Remove item from cart
unset($_SESSION['cart'][$item_id]);

echo json_encode([
    'success' => true,
    'message' => 'Item removed from cart',
    'cart_count' => getCartCount(),
    'cart_total' => getCartTotal()
]);
?>
