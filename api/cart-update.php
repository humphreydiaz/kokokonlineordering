<?php
session_start();
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($item_id <= 0 || $quantity < 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

if (!isset($_SESSION['cart'][$item_id])) {
    echo json_encode(['success' => false, 'message' => 'Item not in cart']);
    exit;
}

// Update quantity
if ($quantity == 0) {
    unset($_SESSION['cart'][$item_id]);
} else {
    $_SESSION['cart'][$item_id]['quantity'] = $quantity;
}

echo json_encode([
    'success' => true,
    'message' => 'Cart updated',
    'cart_count' => getCartCount(),
    'cart_total' => getCartTotal()
]);
?>
