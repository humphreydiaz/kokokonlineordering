<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Reports';

// Get filter parameters
$report_type = isset($_GET['report']) ? $_GET['report'] : 'sales';
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date('Y-m-01'); // First day of current month
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date('Y-m-d'); // Today

// ============ SALES STATISTICS ============
$sales_stats = [];

// Total Sales (excluding cancelled)
$stmt = $pdo->prepare("
    SELECT 
        COALESCE(SUM(total_amount), 0) as total_sales,
        COUNT(*) as total_orders
    FROM orders 
    WHERE status != 'cancelled'
    AND DATE(created_at) BETWEEN ? AND ?
");
$stmt->execute([$date_from, $date_to]);
$sales_stats = $stmt->fetch();

// Average Order Value
$sales_stats['avg_order_value'] = $sales_stats['total_orders'] > 0 
    ? $sales_stats['total_sales'] / $sales_stats['total_orders'] 
    : 0;

// Orders by Status
$stmt = $pdo->prepare("
    SELECT status, COUNT(*) as count
    FROM orders 
    WHERE DATE(created_at) BETWEEN ? AND ?
    GROUP BY status
");
$stmt->execute([$date_from, $date_to]);
$orders_by_status = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// ============ DAILY SALES DATA (for chart) ============
$stmt = $pdo->prepare("
    SELECT 
        DATE(created_at) as date,
        COALESCE(SUM(total_amount), 0) as daily_sales,
        COUNT(*) as order_count
    FROM orders 
    WHERE status != 'cancelled'
    AND DATE(created_at) BETWEEN ? AND ?
    GROUP BY DATE(created_at)
    ORDER BY date ASC
");
$stmt->execute([$date_from, $date_to]);
$daily_sales = $stmt->fetchAll();

// ============ TOP SELLING ITEMS ============
$stmt = $pdo->prepare("
    SELECT 
        oi.item_name,
        SUM(oi.quantity) as total_quantity,
        SUM(oi.subtotal) as total_revenue,
        COUNT(DISTINCT oi.order_id) as order_count
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    WHERE o.status != 'cancelled'
    AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY oi.item_name
    ORDER BY total_quantity DESC
    LIMIT 10
");
$stmt->execute([$date_from, $date_to]);
$top_items = $stmt->fetchAll();

// ============ SALES BY CATEGORY ============
$stmt = $pdo->prepare("
    SELECT 
        c.name as category_name,
        SUM(oi.quantity) as total_quantity,
        SUM(oi.subtotal) as total_revenue
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN menu_items mi ON oi.menu_item_id = mi.id
    JOIN categories c ON mi.category_id = c.id
    WHERE o.status != 'cancelled'
    AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY c.id, c.name
    ORDER BY total_revenue DESC
");
$stmt->execute([$date_from, $date_to]);
$sales_by_category = $stmt->fetchAll();

// ============ ORDER TYPE BREAKDOWN ============
$stmt = $pdo->prepare("
    SELECT 
        order_type,
        COUNT(*) as order_count,
        COALESCE(SUM(total_amount), 0) as total_amount
    FROM orders 
    WHERE status != 'cancelled'
    AND DATE(created_at) BETWEEN ? AND ?
    GROUP BY order_type
");
$stmt->execute([$date_from, $date_to]);
$order_types = $stmt->fetchAll();

// ============ HOURLY SALES PATTERN ============
$stmt = $pdo->prepare("
    SELECT 
        HOUR(created_at) as hour,
        COUNT(*) as order_count,
        COALESCE(SUM(total_amount), 0) as total_sales
    FROM orders 
    WHERE status != 'cancelled'
    AND DATE(created_at) BETWEEN ? AND ?
    GROUP BY HOUR(created_at)
    ORDER BY hour ASC
");
$stmt->execute([$date_from, $date_to]);
$hourly_sales = $stmt->fetchAll();

// ============ RECENT ORDERS ============
$stmt = $pdo->prepare("
    SELECT o.*, COUNT(oi.id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
    WHERE DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY o.id
    ORDER BY o.created_at DESC
    LIMIT 20
");
$stmt->execute([$date_from, $date_to]);
$recent_orders = $stmt->fetchAll();

// ============ COMPARISON WITH PREVIOUS PERIOD ============
$date_diff = (strtotime($date_to) - strtotime($date_from)) / 86400 + 1;
$prev_date_from = date('Y-m-d', strtotime($date_from . " -$date_diff days"));
$prev_date_to = date('Y-m-d', strtotime($date_to . " -$date_diff days"));

$stmt = $pdo->prepare("
    SELECT 
        COALESCE(SUM(total_amount), 0) as total_sales,
        COUNT(*) as total_orders
    FROM orders 
    WHERE status != 'cancelled'
    AND DATE(created_at) BETWEEN ? AND ?
");
$stmt->execute([$prev_date_from, $prev_date_to]);
$prev_stats = $stmt->fetch();

// Calculate percentage change
$sales_change = $prev_stats['total_sales'] > 0 
    ? (($sales_stats['total_sales'] - $prev_stats['total_sales']) / $prev_stats['total_sales']) * 100 
    : 100;
$orders_change = $prev_stats['total_orders'] > 0 
    ? (($sales_stats['total_orders'] - $prev_stats['total_orders']) / $prev_stats['total_orders']) * 100 
    : 100;

include __DIR__ . '/../includes/admin-header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-chart-bar"></i> Reports & Analytics</h1>
    <p>View detailed sales reports and business analytics</p>
</div>

<!-- Date Filter -->
<div class="dashboard-card mb-4">
    <h4><i class="fas fa-filter"></i> Report Filters</h4>
    <form method="GET" class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Date From</label>
            <input type="date" name="date_from" class="form-control" value="<?php echo htmlspecialchars($date_from); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Date To</label>
            <input type="date" name="date_to" class="form-control" value="<?php echo htmlspecialchars($date_to); ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Quick Select</label>
            <select class="form-select" id="quickDateSelect">
                <option value="">Custom Range</option>
                <option value="today">Today</option>
                <option value="yesterday">Yesterday</option>
                <option value="last7days">Last 7 Days</option>
                <option value="last30days">Last 30 Days</option>
                <option value="thismonth">This Month</option>
                <option value="lastmonth">Last Month</option>
                <option value="thisyear">This Year</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">&nbsp;</label>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Generate Report
                </button>
                <button type="button" class="btn btn-success" onclick="exportReport()">
                    <i class="fas fa-file-excel"></i> Export
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Summary Statistics -->
<div class="row dashboard-stats mb-4">
    <div class="col-md-3">
        <div class="stat-card green">
            <div class="stat-content">
                <h3><?php echo formatPrice($sales_stats['total_sales']); ?></h3>
                <p>Total Sales</p>
                <small class="<?php echo $sales_change >= 0 ? 'text-success' : 'text-danger'; ?>">
                    <i class="fas fa-<?php echo $sales_change >= 0 ? 'arrow-up' : 'arrow-down'; ?>"></i>
                    <?php echo number_format(abs($sales_change), 1); ?>% vs previous period
                </small>
            </div>
            <i class="fas fa-peso-sign stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card blue">
            <div class="stat-content">
                <h3><?php echo number_format($sales_stats['total_orders']); ?></h3>
                <p>Total Orders</p>
                <small class="<?php echo $orders_change >= 0 ? 'text-success' : 'text-danger'; ?>">
                    <i class="fas fa-<?php echo $orders_change >= 0 ? 'arrow-up' : 'arrow-down'; ?>"></i>
                    <?php echo number_format(abs($orders_change), 1); ?>% vs previous period
                </small>
            </div>
            <i class="fas fa-shopping-cart stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card orange">
            <div class="stat-content">
                <h3><?php echo formatPrice($sales_stats['avg_order_value']); ?></h3>
                <p>Avg. Order Value</p>
            </div>
            <i class="fas fa-calculator stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card red">
            <div class="stat-content">
                <h3><?php echo isset($orders_by_status['completed']) ? $orders_by_status['completed'] : 0; ?></h3>
                <p>Completed Orders</p>
            </div>
            <i class="fas fa-check-circle stat-icon"></i>
        </div>
    </div>
</div>

<!-- Order Status Breakdown -->
<div class="row mb-4">
    <div class="col-md-2">
        <div class="card text-center p-3">
            <h5 class="text-warning mb-1"><?php echo isset($orders_by_status['pending']) ? $orders_by_status['pending'] : 0; ?></h5>
            <small class="text-muted">Pending</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center p-3">
            <h5 class="text-info mb-1"><?php echo isset($orders_by_status['processing']) ? $orders_by_status['processing'] : 0; ?></h5>
            <small class="text-muted">Processing</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center p-3">
            <h5 class="text-primary mb-1"><?php echo isset($orders_by_status['ready']) ? $orders_by_status['ready'] : 0; ?></h5>
            <small class="text-muted">Ready</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center p-3">
            <h5 class="text-success mb-1"><?php echo isset($orders_by_status['completed']) ? $orders_by_status['completed'] : 0; ?></h5>
            <small class="text-muted">Completed</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center p-3">
            <h5 class="text-danger mb-1"><?php echo isset($orders_by_status['cancelled']) ? $orders_by_status['cancelled'] : 0; ?></h5>
            <small class="text-muted">Cancelled</small>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card text-center p-3 bg-light">
            <h5 class="text-dark mb-1"><?php echo array_sum($orders_by_status ?: []); ?></h5>
            <small class="text-muted">Total</small>
        </div>
    </div>
</div>

<div class="row">
    <!-- Sales Chart -->
    <div class="col-lg-8">
        <div class="dashboard-card mb-4">
            <h4><i class="fas fa-chart-line"></i> Sales Trend</h4>
            <div class="chart-container" style="height: 300px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Order Types Pie Chart -->
    <div class="col-lg-4">
        <div class="dashboard-card mb-4">
            <h4><i class="fas fa-chart-pie"></i> Order Types</h4>
            <div class="chart-container" style="height: 300px;">
                <canvas id="orderTypesChart"></canvas>
            </div>
            <div class="mt-3">
                <?php foreach ($order_types as $type): ?>
                <div class="d-flex justify-content-between mb-2">
                    <span>
                        <i class="fas fa-circle <?php echo $type['order_type'] === 'dine-in' ? 'text-primary' : 'text-success'; ?>"></i>
                        <?php echo ucfirst($type['order_type']); ?>
                    </span>
                    <strong><?php echo $type['order_count']; ?> orders (<?php echo formatPrice($type['total_amount']); ?>)</strong>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Selling Items -->
    <div class="col-lg-6">
        <div class="dashboard-card mb-4">
            <h4><i class="fas fa-fire"></i> Top Selling Items</h4>
            <?php if (empty($top_items)): ?>
                <p class="text-muted text-center py-4">No sales data for this period</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Item Name</th>
                                <th class="text-center">Qty Sold</th>
                                <th class="text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $rank = 1; foreach ($top_items as $item): ?>
                            <tr>
                                <td>
                                    <?php if ($rank <= 3): ?>
                                        <span class="badge bg-<?php echo $rank === 1 ? 'warning' : ($rank === 2 ? 'secondary' : 'danger'); ?>">
                                            <?php echo $rank; ?>
                                        </span>
                                    <?php else: ?>
                                        <?php echo $rank; ?>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($item['item_name']); ?></strong></td>
                                <td class="text-center"><?php echo number_format($item['total_quantity']); ?></td>
                                <td class="text-end text-success"><?php echo formatPrice($item['total_revenue']); ?></td>
                            </tr>
                            <?php $rank++; endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Sales by Category -->
    <div class="col-lg-6">
        <div class="dashboard-card mb-4">
            <h4><i class="fas fa-th-large"></i> Sales by Category</h4>
            <?php if (empty($sales_by_category)): ?>
                <p class="text-muted text-center py-4">No sales data for this period</p>
            <?php else: ?>
                <div class="chart-container" style="height: 250px;">
                    <canvas id="categoryChart"></canvas>
                </div>
                <div class="mt-3">
                    <?php 
                    $total_category_revenue = array_sum(array_column($sales_by_category, 'total_revenue'));
                    foreach ($sales_by_category as $cat): 
                        $percentage = $total_category_revenue > 0 ? ($cat['total_revenue'] / $total_category_revenue) * 100 : 0;
                    ?>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between">
                            <span><?php echo htmlspecialchars($cat['category_name']); ?></span>
                            <span><?php echo formatPrice($cat['total_revenue']); ?> (<?php echo number_format($percentage, 1); ?>%)</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: <?php echo $percentage; ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Hourly Sales Pattern -->
<div class="dashboard-card mb-4">
    <h4><i class="fas fa-clock"></i> Hourly Sales Pattern</h4>
    <div class="chart-container" style="height: 250px;">
        <canvas id="hourlyChart"></canvas>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="dashboard-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="fas fa-receipt"></i> Recent Orders</h4>
        <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-sm btn-outline-primary">
            View All Orders
        </a>
    </div>
    
    <?php if (empty($recent_orders)): ?>
        <p class="text-muted text-center py-4">No orders found for this period</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover" id="ordersTable">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Type</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_orders as $order): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td>
                            <span class="badge <?php echo $order['order_type'] === 'dine-in' ? 'bg-primary' : 'bg-success'; ?>">
                                <?php echo ucfirst($order['order_type']); ?>
                            </span>
                        </td>
                        <td><?php echo $order['item_count']; ?> items</td>
                        <td><?php echo formatPrice($order['total_amount']); ?></td>
                        <td>
                            <span class="badge <?php echo getStatusBadgeClass($order['status']); ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td><?php echo formatDateTime($order['created_at']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<style>
@media print {
    .sidebar, .top-navbar, .btn, form, .page-header p {
        display: none !important;
    }
    
    .main-content {
        margin-left: 0 !important;
        padding: 20px !important;
    }
    
    .dashboard-card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        page-break-inside: avoid;
    }
    
    .page-header h1 {
        font-size: 20px !important;
    }
}

.stat-card small {
    font-size: 11px;
}
</style>

<script>
// Quick Date Select
document.getElementById('quickDateSelect').addEventListener('change', function() {
    const today = new Date();
    let dateFrom, dateTo;
    
    switch(this.value) {
        case 'today':
            dateFrom = dateTo = formatDate(today);
            break;
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            dateFrom = dateTo = formatDate(yesterday);
            break;
        case 'last7days':
            dateTo = formatDate(today);
            const last7 = new Date(today);
            last7.setDate(last7.getDate() - 6);
            dateFrom = formatDate(last7);
            break;
        case 'last30days':
            dateTo = formatDate(today);
            const last30 = new Date(today);
            last30.setDate(last30.getDate() - 29);
            dateFrom = formatDate(last30);
            break;
        case 'thismonth':
            dateFrom = formatDate(new Date(today.getFullYear(), today.getMonth(), 1));
            dateTo = formatDate(today);
            break;
        case 'lastmonth':
            const lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            dateFrom = formatDate(lastMonth);
            dateTo = formatDate(new Date(today.getFullYear(), today.getMonth(), 0));
            break;
        case 'thisyear':
            dateFrom = formatDate(new Date(today.getFullYear(), 0, 1));
            dateTo = formatDate(today);
            break;
        default:
            return;
    }
    
    document.querySelector('input[name="date_from"]').value = dateFrom;
    document.querySelector('input[name="date_to"]').value = dateTo;
});

function formatDate(date) {
    return date.toISOString().split('T')[0];
}

function exportReport() {
    window.print();
}

// Sales Trend Chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_map(function($d) { return date('M d', strtotime($d['date'])); }, $daily_sales)); ?>,
        datasets: [{
            label: 'Sales',
            data: <?php echo json_encode(array_column($daily_sales, 'daily_sales')); ?>,
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Orders',
            data: <?php echo json_encode(array_column($daily_sales, 'order_count')); ?>,
            borderColor: '#007bff',
            backgroundColor: 'transparent',
            tension: 0.4,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            intersect: false,
            mode: 'index'
        },
        scales: {
            y: {
                beginAtZero: true,
                position: 'left',
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            },
            y1: {
                beginAtZero: true,
                position: 'right',
                grid: {
                    drawOnChartArea: false
                },
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Order Types Pie Chart
const orderTypesCtx = document.getElementById('orderTypesChart').getContext('2d');
new Chart(orderTypesCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_map(function($t) { return ucfirst($t['order_type']); }, $order_types)); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($order_types, 'order_count')); ?>,
            backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Category Bar Chart
<?php if (!empty($sales_by_category)): ?>
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($sales_by_category, 'category_name')); ?>,
        datasets: [{
            label: 'Revenue',
            data: <?php echo json_encode(array_column($sales_by_category, 'total_revenue')); ?>,
            backgroundColor: [
                '#dc3545', '#fd7e14', '#ffc107', '#28a745', 
                '#20c997', '#17a2b8', '#007bff'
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
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            }
        }
    }
});
<?php endif; ?>

// Hourly Sales Chart
const hourlyCtx = document.getElementById('hourlyChart').getContext('2d');
const hourlyLabels = [];
const hourlyData = [];
const hourlyOrders = [];

// Fill in all 24 hours
for (let i = 0; i < 24; i++) {
    hourlyLabels.push(i.toString().padStart(2, '0') + ':00');
    hourlyData.push(0);
    hourlyOrders.push(0);
}

// Populate with actual data
<?php foreach ($hourly_sales as $h): ?>
hourlyData[<?php echo $h['hour']; ?>] = <?php echo $h['total_sales']; ?>;
hourlyOrders[<?php echo $h['hour']; ?>] = <?php echo $h['order_count']; ?>;
<?php endforeach; ?>

new Chart(hourlyCtx, {
    type: 'bar',
    data: {
        labels: hourlyLabels,
        datasets: [{
            label: 'Sales (₱)',
            data: hourlyData,
            backgroundColor: 'rgba(220, 53, 69, 0.7)',
            yAxisID: 'y'
        }, {
            label: 'Orders',
            data: hourlyOrders,
            type: 'line',
            borderColor: '#007bff',
            backgroundColor: 'transparent',
            tension: 0.4,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                position: 'left',
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            },
            y1: {
                beginAtZero: true,
                position: 'right',
                grid: {
                    drawOnChartArea: false
                }
            }
        }
    }
});

// Initialize DataTable
$(document).ready(function() {
    $('#ordersTable').DataTable({
        order: [[6, 'desc']],
        pageLength: 10,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success btn-sm'
            },
            {
                extend: 'csv',
                text: '<i class="fas fa-file-csv"></i> CSV',
                className: 'btn btn-info btn-sm'
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> Print',
                className: 'btn btn-secondary btn-sm'
            }
        ]
    });
});
</script>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
