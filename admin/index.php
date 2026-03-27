<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Admin Dashboard';

// Fetch dashboard statistics
$stats = [];

// Total orders
$stats['total_orders'] = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

// Pending orders
$stats['pending_orders'] = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// Today's revenue
$stats['today_revenue'] = $pdo->query("
    SELECT COALESCE(SUM(total_amount), 0) 
    FROM orders 
    WHERE DATE(created_at) = CURDATE() 
    AND status != 'cancelled'
")->fetchColumn();

// Total customers (today, including guests)
$stats['total_customers'] = $pdo->query("SELECT COUNT(DISTINCT id) FROM orders WHERE DATE(created_at) = CURDATE() AND customer_name IS NOT NULL AND customer_name != ''")->fetchColumn();

// Monthly revenue
$stats['monthly_revenue'] = $pdo->query("
    SELECT COALESCE(SUM(total_amount), 0) 
    FROM orders 
    WHERE MONTH(created_at) = MONTH(CURDATE()) 
    AND YEAR(created_at) = YEAR(CURDATE())
    AND status != 'cancelled'
")->fetchColumn();

// Order status breakdown
$status_stats = [
    'pending' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
    'processing' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'processing'")->fetchColumn(),
    'ready' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'ready'")->fetchColumn(),
    'completed' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn(),
    'cancelled' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'cancelled'")->fetchColumn()
];

// Recent orders
$stmt = $pdo->query("
    SELECT o.*, COUNT(oi.id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    GROUP BY o.id
    ORDER BY o.created_at DESC
    LIMIT 10
");
$recent_orders = $stmt->fetchAll();

// Top selling items
$stmt = $pdo->query("
    SELECT oi.item_name, SUM(oi.quantity) as total_sold, SUM(oi.subtotal) as revenue
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status != 'cancelled'
    GROUP BY oi.item_name
    ORDER BY total_sold DESC
    LIMIT 5
");
$top_items = $stmt->fetchAll();

// Sales chart data (last 7 days)
$sales_chart_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(total_amount), 0) as daily_sales
        FROM orders
        WHERE DATE(created_at) = ? AND status != 'cancelled'
    ");
    $stmt->execute([$date]);
    $sales_chart_data[] = [
        'date' => date('M d', strtotime($date)),
        'sales' => $stmt->fetchColumn()
    ];
}

include __DIR__ . '/../includes/admin-header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
    <p>Welcome back, <?php echo isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : 'Admin'; ?>! Here's what's happening today.</p>
</div>

<!-- Statistics Cards -->
<div class="row dashboard-stats">
    <div class="col-md-3">
        <div class="stat-card blue">
            <div class="stat-content">
                <h3 class="total-orders-count"><?php echo $stats['total_orders']; ?></h3>
                <p>Total Orders</p>
            </div>
            <i class="fas fa-shopping-cart stat-icon"></i>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card orange">
            <div class="stat-content">
                <h3 class="pending-orders-count"><?php echo $stats['pending_orders']; ?></h3>
                <p>Pending Orders</p>
            </div>
            <i class="fas fa-clock stat-icon"></i>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card green">
            <div class="stat-content">
                <h3 class="today-revenue"><?php echo formatPrice($stats['today_revenue']); ?></h3>
                <p>Today's Revenue</p>
            </div>
            <i class="fas fa-peso-sign stat-icon"></i>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card red">
            <div class="stat-content">
                <h3 class="total-customers"><?php echo $stats['total_customers']; ?></h3>
                <p>Total Customers Today</p>
            </div>
            <i class="fas fa-users stat-icon"></i>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <a href="<?php echo SITE_URL; ?>/admin/menu-management.php?action=add" class="quick-action-btn">
        <i class="fas fa-plus-circle"></i>
        <h5>Add Menu Item</h5>
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/orders.php?status=pending" class="quick-action-btn">
        <i class="fas fa-list"></i>
        <h5>View Orders</h5>
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/inventory.php" class="quick-action-btn">
        <i class="fas fa-boxes"></i>
        <h5>Manage Inventory</h5>
    </a>
    <a href="<?php echo SITE_URL; ?>/admin/reports.php" class="quick-action-btn">
        <i class="fas fa-chart-line"></i>
        <h5>View Reports</h5>
    </a>
</div>

<div class="row">
    <!-- Sales Chart -->
    <div class="col-lg-8">
        <div class="dashboard-card">
            <h4><i class="fas fa-chart-area"></i> Sales Overview (Last 7 Days)</h4>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
        
        <!-- Recent Orders -->
        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4><i class="fas fa-receipt"></i> Recent Orders</h4>
                <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-sm btn-outline-primary">
                    View All
                </a>
            </div>
            
            <?php if (empty($recent_orders)): ?>
                <p class="text-muted text-center py-3">No orders yet</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td><?php echo $order['item_count']; ?> items</td>
                                <td><?php echo formatPrice($order['total_amount']); ?></td>
                                <td>
                                    <span class="badge <?php echo getStatusBadgeClass($order['status']); ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($order['created_at']); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Right Sidebar -->
    <div class="col-lg-4">
        <!-- Order Status Breakdown -->
        <div class="dashboard-card">
            <h4><i class="fas fa-chart-pie"></i> Order Status</h4>
            <div class="chart-container" style="height: 250px;">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="mt-3">
                <div class="d-flex justify-content-between mb-2">
                    <span><i class="fas fa-circle text-warning"></i> Pending</span>
                    <strong><?php echo $status_stats['pending']; ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span><i class="fas fa-circle text-info"></i> Processing</span>
                    <strong><?php echo $status_stats['processing']; ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span><i class="fas fa-circle text-primary"></i> Ready</span>
                    <strong><?php echo $status_stats['ready']; ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span><i class="fas fa-circle text-success"></i> Completed</span>
                    <strong><?php echo $status_stats['completed']; ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span><i class="fas fa-circle text-danger"></i> Cancelled</span>
                    <strong><?php echo $status_stats['cancelled']; ?></strong>
                </div>
            </div>
        </div>
        
        <!-- Top Selling Items -->
        <div class="dashboard-card">
            <h4><i class="fas fa-fire"></i> Top Selling Items</h4>
            <?php if (empty($top_items)): ?>
                <p class="text-muted text-center py-3">No sales data yet</p>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($top_items as $item): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0"><?php echo htmlspecialchars($item['item_name']); ?></h6>
                            <small class="text-muted"><?php echo $item['total_sold']; ?> sold</small>
                        </div>
                        <span class="badge bg-success rounded-pill">
                            <?php echo formatPrice($item['revenue']); ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Monthly Summary -->
        <div class="dashboard-card">
            <h4><i class="fas fa-calendar-alt"></i> This Month</h4>
            <div class="text-center py-3">
                <h2 class="text-success"><?php echo formatPrice($stats['monthly_revenue']); ?></h2>
                <p class="text-muted">Total Revenue</p>
            </div>
        </div>
    </div>
</div>

<script>
// Sales Line Chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($sales_chart_data, 'date')); ?>,
        datasets: [{
            label: 'Sales',
            data: <?php echo json_encode(array_column($sales_chart_data, 'sales')); ?>,
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + value;
                    }
                }
            }
        }
    }
});

// Status Pie Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
const statusChart = new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Processing', 'Ready', 'Completed', 'Cancelled'],
        datasets: [{
            data: [
                <?php echo $status_stats['pending']; ?>,
                <?php echo $status_stats['processing']; ?>,
                <?php echo $status_stats['ready']; ?>,
                <?php echo $status_stats['completed']; ?>,
                <?php echo $status_stats['cancelled']; ?>
            ],
            backgroundColor: [
                '#ffc107',
                '#17a2b8',
                '#007bff',
                '#28a745',
                '#dc3545'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
