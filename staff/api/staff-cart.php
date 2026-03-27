<?php
session_start();
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/auth.php';

header('Content-Type: application/json');

// Require staff authentication
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$action = isset($_POST['action']) ? $_POST['action'] : '';
$item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

// Initialize staff cart
if (!isset($_SESSION['staff_cart'])) {
    $_SESSION['staff_cart'] = [];
}

switch ($action) {
    case 'add':
        if ($item_id <= 0 || $quantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid item or quantity']);
            exit;
        }

        // Fetch item from database
        $stmt = $pdo->prepare("
            SELECT m.*, c.name as category_name 
            FROM menu_items m 
            JOIN categories c ON m.category_id = c.id 
            WHERE m.id = ? AND m.is_available = 1
        ");
        $stmt->execute([$item_id]);
        $item = $stmt->fetch();

        if (!$item) {
            echo json_encode(['success' => false, 'message' => 'Item not found or unavailable']);
            exit;
        }

        // Add or increment
        if (isset($_SESSION['staff_cart'][$item_id])) {
            $_SESSION['staff_cart'][$item_id]['quantity'] += $quantity;
        } else {
            $_SESSION['staff_cart'][$item_id] = [
                'id' => $item['id'],
                'name' => $item['name'],
                'price' => (float)$item['price'],
                'quantity' => $quantity,
                'image' => $item['image'],
                'category' => $item['category_name']
            ];
        }

        echo json_encode(['success' => true, 'message' => 'Item added', 'cart' => $_SESSION['staff_cart']]);
        break;

    case 'update':
        if ($item_id <= 0 || $quantity < 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            exit;
        }

        if (!isset($_SESSION['staff_cart'][$item_id])) {
            echo json_encode(['success' => false, 'message' => 'Item not in cart']);
            exit;
        }

        if ($quantity == 0) {
            unset($_SESSION['staff_cart'][$item_id]);
        } else {
            $_SESSION['staff_cart'][$item_id]['quantity'] = $quantity;
        }

        echo json_encode(['success' => true, 'message' => 'Cart updated', 'cart' => $_SESSION['staff_cart']]);
        break;

    case 'remove':
        if ($item_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid item ID']);
            exit;
        }

        if (isset($_SESSION['staff_cart'][$item_id])) {
            unset($_SESSION['staff_cart'][$item_id]);
        }

        echo json_encode(['success' => true, 'message' => 'Item removed', 'cart' => $_SESSION['staff_cart']]);
        break;

    case 'clear':
        $_SESSION['staff_cart'] = [];
        echo json_encode(['success' => true, 'message' => 'Cart cleared', 'cart' => $_SESSION['staff_cart']]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        break;
}
