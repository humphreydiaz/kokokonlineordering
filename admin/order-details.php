<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Order Details';

// Get order ID
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$order_id) {
    header('Location: ' . SITE_URL . '/admin/orders.php');
    exit;
}

// Fetch order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: ' . SITE_URL . '/admin/orders.php');
    exit;
}

// Fetch order items
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();

include __DIR__ . '/../includes/admin-header.php';
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1><i class="fas fa-receipt"></i> Order Details</h1>
            <p>Order #<?php echo htmlspecialchars($order['order_number']); ?></p>
        </div>
        <div>
            <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
            <a href="<?php echo SITE_URL; ?>/staff/print-order.php?id=<?php echo $order_id; ?>" 
               target="_blank" class="btn btn-primary">
                <i class="fas fa-print"></i> Print Receipt
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Order Information -->
    <div class="col-lg-8">
        <div class="dashboard-card">
            <h4><i class="fas fa-info-circle"></i> Order Information</h4>
            <hr>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Order Number:</strong><br>
                    <span class="text-muted"><?php echo htmlspecialchars($order['order_number']); ?></span>
                </div>
                <div class="col-md-6">
                    <strong>Order Date:</strong><br>
                    <span class="text-muted"><?php echo date('F d, Y h:i A', strtotime($order['created_at'])); ?></span>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Status:</strong><br>
                    <?php
                    $badge_class = '';
                    switch($order['status']) {
                        case 'pending':
                            $badge_class = 'bg-warning text-dark';
                            break;
                        case 'processing':
                            $badge_class = 'bg-info';
                            break;
                        case 'ready':
                            $badge_class = 'bg-primary';
                            break;
                        case 'completed':
                            $badge_class = 'bg-success';
                            break;
                        case 'cancelled':
                            $badge_class = 'bg-danger';
                            break;
                        default:
                            $badge_class = 'bg-secondary';
                    }
                    ?>
                    <span class="badge <?php echo $badge_class; ?> badge-lg mt-2">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                    <?php if (!empty($order['discount_type']) && $order['discount_type'] !== 'none'): ?>
                    <br>
                    <span class="badge bg-success mt-2">
                        <i class="fas fa-tags"></i> <?php echo $order['discount_type'] === 'pwd' ? 'PWD' : 'Senior Citizen'; ?> Discount Applied
                    </span>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <strong>Payment Method:</strong><br>
                    <span class="text-muted"><?php echo htmlspecialchars($order['payment_method'] ?? 'Not specified'); ?></span>
                </div>
            </div>
            
            <?php if ($order['special_instructions']): ?>
            <div class="alert alert-info">
                <strong><i class="fas fa-comment"></i> Special Instructions:</strong><br>
                <?php echo nl2br(htmlspecialchars($order['special_instructions'])); ?>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Order Items -->
        <div class="dashboard-card">
            <h4><i class="fas fa-list"></i> Order Items</h4>
            <hr>
            
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($item['item_name']); ?></strong>
                                <?php if ($item['special_notes']): ?>
                                    <br><small class="text-muted"><?php echo htmlspecialchars($item['special_notes']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo formatPrice($item['price']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td class="text-end"><strong><?php echo formatPrice($item['subtotal']); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <?php if (!empty($order['discount_type']) && $order['discount_type'] !== 'none'): ?>
                        <?php
                            $original_amount = $order['total_amount'] + $order['discount_amount'];
                        ?>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                            <td class="text-end">
                                <strong><?php echo formatPrice($original_amount); ?></strong>
                            </td>
                        </tr>
                        <tr style="background-color: #d4edda;">
                            <td colspan="3" class="text-end">
                                <strong>
                                    <i class="fas fa-tags"></i> 
                                    <?php echo $order['discount_type'] === 'pwd' ? 'PWD' : 'Senior Citizen'; ?> Discount (20%):
                                </strong>
                            </td>
                            <td class="text-end">
                                <strong class="text-success">-<?php echo formatPrice($order['discount_amount']); ?></strong>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td class="text-end">
                                <h4 class="text-success mb-0"><?php echo formatPrice($order['total_amount']); ?></h4>
                            </td>
                        </tr>
                        <?php if (!empty($order['amount_tendered'])): ?>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Cash Tendered:</strong></td>
                            <td class="text-end">
                                <span class="fs-5"><?php echo formatPrice($order['amount_tendered']); ?></span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Change:</strong></td>
                            <td class="text-end">
                                <span class="fs-5 text-primary"><?php echo formatPrice($order['change_amount']); ?></span>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Customer Information -->
    <div class="col-lg-4">
        <div class="dashboard-card">
            <h4><i class="fas fa-user"></i> Customer Information</h4>
            <hr>
            
            <div class="mb-3">
                <strong>Name:</strong><br>
                <span class="text-muted"><?php echo htmlspecialchars($order['customer_name']); ?></span>
            </div>
            
            <?php if (!empty($order['order_type'])): ?>
            <div class="mb-3">
                <strong>Order Type:</strong><br>
                <span class="badge bg-primary"><?php echo ucfirst(str_replace('-', ' ', $order['order_type'])); ?></span>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($order['table_number'])): ?>
            <div class="mb-3">
                <strong>Table Number:</strong><br>
                <span class="badge bg-success">Table <?php echo htmlspecialchars($order['table_number']); ?></span>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($order['customer_phone'])): ?>
            <div class="mb-3">
                <strong>Phone:</strong><br>
                <a href="tel:<?php echo htmlspecialchars($order['customer_phone']); ?>" class="text-decoration-none">
                    <i class="fas fa-phone"></i> <?php echo htmlspecialchars($order['customer_phone']); ?>
                </a>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($order['customer_email'])): ?>
            <div class="mb-3">
                <strong>Email:</strong><br>
                <a href="mailto:<?php echo htmlspecialchars($order['customer_email']); ?>" class="text-decoration-none">
                    <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($order['customer_email']); ?>
                </a>
            </div>
            <?php endif; ?>
            
            <?php if (!empty($order['customer_address'])): ?>
            <div class="mb-3">
                <strong>Address:</strong><br>
                <span class="text-muted"><?php echo nl2br(htmlspecialchars($order['customer_address'])); ?></span>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Quick Actions -->
        <div class="dashboard-card">
            <h4><i class="fas fa-bolt"></i> Quick Actions</h4>
            <hr>
            
            <div class="d-grid gap-2">
                <?php if ($order['status'] === 'pending'): ?>
                <button class="btn btn-info" onclick="updateOrderStatus(<?php echo $order_id; ?>, 'processing')">
                    <i class="fas fa-play"></i> Start Processing
                </button>
                <?php endif; ?>
                
                <?php if ($order['status'] === 'processing'): ?>
                <button class="btn btn-primary" onclick="updateOrderStatus(<?php echo $order_id; ?>, 'ready')">
                    <i class="fas fa-check"></i> Mark as Ready
                </button>
                <?php endif; ?>
                
                <?php if ($order['status'] === 'ready'): ?>
                <button class="btn btn-success" onclick="updateOrderStatus(<?php echo $order_id; ?>, 'completed')">
                    <i class="fas fa-check-double"></i> Complete Order
                </button>
                <?php endif; ?>
                
                <?php if ($order['status'] !== 'cancelled' && $order['status'] !== 'completed'): ?>
                <button class="btn btn-danger" onclick="updateOrderStatus(<?php echo $order_id; ?>, 'cancelled')">
                    <i class="fas fa-times"></i> Cancel Order
                </button>
                <?php endif; ?>
                
                <a href="<?php echo SITE_URL; ?>/staff/print-order.php?id=<?php echo $order_id; ?>" 
                   target="_blank" class="btn btn-outline-primary">
                    <i class="fas fa-print"></i> Print Receipt
                </a>
            </div>
        </div>
        
        <!-- Timeline -->
        <div class="dashboard-card">
            <h4><i class="fas fa-history"></i> Order Timeline</h4>
            <hr>
            
            <div class="timeline">
                <div class="timeline-item">
                    <i class="fas fa-circle text-success"></i>
                    <div>
                        <strong>Order Placed</strong><br>
                        <small class="text-muted"><?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></small>
                    </div>
                </div>
                
                <?php if ($order['updated_at'] !== $order['created_at']): ?>
                <div class="timeline-item">
                    <i class="fas fa-circle <?php echo $order['status'] === 'completed' ? 'text-success' : 'text-warning'; ?>"></i>
                    <div>
                        <strong>Status: <?php echo ucfirst($order['status']); ?></strong><br>
                        <small class="text-muted"><?php echo date('M d, Y h:i A', strtotime($order['updated_at'])); ?></small>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    padding-bottom: 20px;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -23px;
    top: 20px;
    width: 2px;
    height: calc(100% - 10px);
    background: #dee2e6;
}

.timeline-item i {
    position: absolute;
    left: -28px;
    top: 5px;
    font-size: 0.7rem;
}
</style>

<script>
$(document).ready(function() {
    $('.status-select').on('change', function() {
        const orderId = $(this).data('order-id');
        const newStatus = $(this).val();
        updateOrderStatus(orderId, newStatus);
    });
});
</script>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
