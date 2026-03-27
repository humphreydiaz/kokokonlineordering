<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Order Management';

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$sql = "SELECT o.*, COUNT(oi.id) as item_count
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id";

$conditions = [];
$params = [];

if ($status_filter !== 'all') {
    $conditions[] = "o.status = ?";
    $params[] = $status_filter;
}

if (!empty($search)) {
    $conditions[] = "(o.order_number LIKE ? OR o.customer_name LIKE ? OR o.customer_phone LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " GROUP BY o.id ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Get order counts by status
$status_counts = [
    'all' => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
    'pending' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
    'processing' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'processing'")->fetchColumn(),
    'ready' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'ready'")->fetchColumn(),
    'completed' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn(),
    'cancelled' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'cancelled'")->fetchColumn()
];

include __DIR__ . '/../includes/admin-header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-shopping-cart"></i> Order Management</h1>
    <p>View and manage all customer orders</p>
</div>

<!-- Filter Tabs -->
<div class="dashboard-card">
    <ul class="nav nav-pills mb-3">
        <li class="nav-item">
            <a class="nav-link <?php echo $status_filter === 'all' ? 'active' : ''; ?>" 
               href="?status=all">
                All Orders <span class="badge bg-secondary"><?php echo $status_counts['all']; ?></span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $status_filter === 'pending' ? 'active' : ''; ?>" 
               href="?status=pending">
                Pending <span class="badge bg-warning"><?php echo $status_counts['pending']; ?></span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $status_filter === 'processing' ? 'active' : ''; ?>" 
               href="?status=processing">
                Processing <span class="badge bg-info"><?php echo $status_counts['processing']; ?></span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $status_filter === 'ready' ? 'active' : ''; ?>" 
               href="?status=ready">
                Ready <span class="badge bg-primary"><?php echo $status_counts['ready']; ?></span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $status_filter === 'completed' ? 'active' : ''; ?>" 
               href="?status=completed">
                Completed <span class="badge bg-success"><?php echo $status_counts['completed']; ?></span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?php echo $status_filter === 'cancelled' ? 'active' : ''; ?>" 
               href="?status=cancelled">
                Cancelled <span class="badge bg-danger"><?php echo $status_counts['cancelled']; ?></span>
            </a>
        </li>
    </ul>
    
    <!-- Search Bar -->
    <form method="GET" class="row g-3 mb-3">
        <input type="hidden" name="status" value="<?php echo htmlspecialchars($status_filter); ?>">
        <div class="col-md-10">
            <input type="text" class="form-control" name="search" 
                   placeholder="Search by order number, customer name, or phone..." 
                   value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-search"></i> Search
            </button>
        </div>
    </form>
    
    <!-- Orders Table -->
    <?php if (empty($orders)): ?>
        <div class="alert alert-info text-center">
            <i class="fas fa-inbox fa-3x mb-3"></i>
            <h5>No orders found</h5>
            <p>There are no orders matching your criteria.</p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Order Type</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                        </td>
                        <td><?php echo formatDate($order['created_at']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($order['customer_name']); ?>
                            <?php if (!empty($order['customer_email'])): ?>
                                <br><small class="text-muted"><?php echo htmlspecialchars($order['customer_email']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($order['customer_phone'])): ?>
                                <?php echo htmlspecialchars($order['customer_phone']); ?>
                            <?php elseif (!empty($order['order_type'])): ?>
                                <span class="badge bg-primary"><?php echo ucfirst(str_replace('-', ' ', $order['order_type'])); ?></span>
                                <?php if (!empty($order['table_number'])): ?>
                                    <br><span class="badge bg-success mt-1">Table <?php echo htmlspecialchars($order['table_number']); ?></span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $order['item_count']; ?> items</td>
                        <td><strong><?php echo formatPrice($order['total_amount']); ?></strong></td>
                        <td>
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
                            <span class="badge <?php echo $badge_class; ?> badge-lg">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="<?php echo SITE_URL; ?>/admin/order-details.php?id=<?php echo $order['id']; ?>" 
                                   class="btn btn-sm btn-info" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo SITE_URL; ?>/staff/print-order.php?id=<?php echo $order['id']; ?>" 
                                   target="_blank" class="btn btn-sm btn-primary" title="Print Receipt">
                                    <i class="fas fa-print"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
