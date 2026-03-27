<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$item_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($item_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid item ID']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT m.*, c.name as category_name 
        FROM menu_items m 
        JOIN categories c ON m.category_id = c.id 
        WHERE m.id = ?
    ");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch();
    
    if (!$item) {
        echo json_encode(['success' => false, 'message' => 'Item not found']);
        exit;
    }
    
    // Add image URL with proper encoding for filenames with spaces/special chars
    if ($item['image']) {
        $item['image_url'] = UPLOAD_URL . rawurlencode($item['image']);
    } else {
        $item['image_url'] = SITE_URL . '/assets/images/default_menu_image.jpg';
    }
    
    echo json_encode($item);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to fetch item']);
}
?>
