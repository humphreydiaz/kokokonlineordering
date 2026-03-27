<?php
/**
 * Common Functions
 * KOKOK CHICKEN INASAL - Online Ordering System
 */

/**
 * Sanitize input data
 */
function sanitize($data) {
    if ($data === null) {
        return '';
    }
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Format price with currency symbol
 */
function formatPrice($price) {
    return '&#8369; ' . number_format((float)$price, 2);
}

/**
 * Generate unique order number
 */
function generateOrderNumber() {
    return ORDER_PREFIX . date('Ymd') . rand(1000, 9999);
}

/**
 * Redirect to another page
 */
function redirect($url) {
    header("Location: " . $url);
    exit();
}

/**
 * Show alert message
 */
function setAlert($message, $type = 'success') {
    $_SESSION['alert'] = [
        'message' => $message,
        'type' => $type
    ];
}

/**
 * Display alert message
 */
function displayAlert() {
    if (isset($_SESSION['alert'])) {
        $alert = $_SESSION['alert'];
        $alertClass = $alert['type'] === 'success' ? 'alert-success' : 'alert-danger';
        echo '<div class="alert ' . $alertClass . ' alert-dismissible fade show" role="alert">';
        echo htmlspecialchars($alert['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
        unset($_SESSION['alert']);
    }
}

/**
 * Get cart total
 */
function getCartTotal() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

/**
 * Get cart item count
 */
function getCartCount() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return 0;
    }
    
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += $item['quantity'];
    }
    return $count;
}

/**
 * Upload image file
 */
function uploadImage($file) {
    // Check if file was uploaded
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No file uploaded or upload error'];
    }
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds maximum limit'];
    }
    
    // Check file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    // Generate unique filename
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = UPLOAD_DIR . $filename;
    
    // Create upload directory if it doesn't exist
    if (!file_exists(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0777, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename];
    } else {
        return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
}

/**
 * Delete image file
 */
function deleteImage($filename) {
    if (empty($filename)) {
        return false;
    }
    
    $filepath = UPLOAD_DIR . $filename;
    if (file_exists($filepath)) {
        return unlink($filepath);
    }
    return false;
}

/**
 * Get order status badge class
 */
function getStatusBadgeClass($status) {
    $classes = [
        'pending' => 'bg-warning',
        'processing' => 'bg-info',
        'ready' => 'bg-primary',
        'completed' => 'bg-success',
        'cancelled' => 'bg-danger'
    ];
    return $classes[$status] ?? 'bg-secondary';
}

/**
 * Format date and time
 */
function formatDateTime($datetime) {
    return date('M d, Y h:i A', strtotime($datetime));
}

/**
 * Format date only
 */
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

/**
 * Auto stock-out expired ingredients
 * Finds ingredients whose expiry_date is today or past, with quantity > 0,
 * sets their quantity to 0, and logs the stock_out transaction.
 */
function autoStockOutExpired($pdo) {
    $today = date('Y-m-d');

    // Find expired ingredients that still have stock
    $stmt = $pdo->prepare("
        SELECT id, name, quantity 
        FROM ingredients 
        WHERE expiry_date IS NOT NULL 
          AND expiry_date <= ? 
          AND quantity > 0
    ");
    $stmt->execute([$today]);
    $expired = $stmt->fetchAll();

    if (empty($expired)) {
        return 0;
    }

    $count = 0;

    foreach ($expired as $item) {
        try {
            $pdo->beginTransaction();

            // Set quantity to 0
            $stmt = $pdo->prepare("
                UPDATE ingredients SET quantity = 0, updated_at = NOW() WHERE id = ?
            ");
            $stmt->execute([$item['id']]);

            // Log the stock_out transaction
            $stmt = $pdo->prepare("
                INSERT INTO ingredient_logs (ingredient_id, transaction_type, quantity, notes, created_by, created_at)
                VALUES (?, 'stock_out', ?, ?, NULL, NOW())
            ");
            $stmt->execute([
                $item['id'],
                $item['quantity'],
                'Auto stock-out: ingredient expired on ' . $today
            ]);

            $pdo->commit();
            $count++;
        } catch (PDOException $e) {
            $pdo->rollBack();
            // Silently continue to next item
        }
    }

    return $count;
}

// Note: checkSessionTimeout() is defined in auth.php
?>
