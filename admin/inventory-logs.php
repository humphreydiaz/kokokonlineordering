<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Inventory Logs';

// Auto stock-out expired ingredients
autoStockOutExpired($pdo);

// Get filter parameters
$ingredient_id = isset($_GET['ingredient']) ? intval($_GET['ingredient']) : null;
$transaction_type = isset($_GET['type']) ? $_GET['type'] : null;
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : null;
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : null;

// Build query
$query = "
    SELECT 
        il.*,
        i.name as ingredient_name,
        i.unit,
        i.category,
        u.full_name as user_name
    FROM ingredient_logs il
    LEFT JOIN ingredients i ON il.ingredient_id = i.id
    LEFT JOIN users u ON il.created_by = u.id
    WHERE 1=1
";

$params = [];

if ($ingredient_id) {
    $query .= " AND il.ingredient_id = ?";
    $params[] = $ingredient_id;
}

if ($transaction_type && $transaction_type !== 'all') {
    $query .= " AND il.transaction_type = ?";
    $params[] = $transaction_type;
}

if ($date_from) {
    $query .= " AND DATE(il.created_at) >= ?";
    $params[] = $date_from;
}

if ($date_to) {
    $query .= " AND DATE(il.created_at) <= ?";
    $params[] = $date_to;
}

$query .= " ORDER BY il.created_at DESC LIMIT 500";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// Get all ingredients for filter dropdown
$ingredients = $pdo->query("SELECT id, name, category FROM ingredients ORDER BY category, name")->fetchAll();

// Get statistics
$stats_query = "
    SELECT 
        COUNT(*) as total_transactions,
        SUM(CASE WHEN transaction_type = 'stock_in' THEN 1 ELSE 0 END) as stock_in_count,
        SUM(CASE WHEN transaction_type = 'stock_out' THEN 1 ELSE 0 END) as stock_out_count,
        SUM(CASE WHEN transaction_type = 'adjustment' THEN 1 ELSE 0 END) as adjustment_count
    FROM ingredient_logs
    WHERE 1=1
";

$stats_params = [];
if ($date_from) {
    $stats_query .= " AND DATE(created_at) >= ?";
    $stats_params[] = $date_from;
}
if ($date_to) {
    $stats_query .= " AND DATE(created_at) <= ?";
    $stats_params[] = $date_to;
}

$stmt = $pdo->prepare($stats_query);
$stmt->execute($stats_params);
$stats = $stmt->fetch();

// Handle null values from empty table
$stats['total_transactions'] = $stats['total_transactions'] ?? 0;
$stats['stock_in_count'] = $stats['stock_in_count'] ?? 0;
$stats['stock_out_count'] = $stats['stock_out_count'] ?? 0;
$stats['adjustment_count'] = $stats['adjustment_count'] ?? 0;

include __DIR__ . '/../includes/admin-header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-history"></i> Inventory Transaction Logs</h1>
    <p>View all inventory stock movements and transactions</p>
</div>

<!-- Statistics Cards -->
<div class="row dashboard-stats mb-4">
    <div class="col-md-3">
        <div class="stat-card blue">
            <div class="stat-content">
                <h3><?php echo number_format($stats['total_transactions']); ?></h3>
                <p>Total Transactions</p>
            </div>
            <i class="fas fa-list stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card green">
            <div class="stat-content">
                <h3><?php echo number_format($stats['stock_in_count']); ?></h3>
                <p>Stock In</p>
            </div>
            <i class="fas fa-arrow-down stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card orange">
            <div class="stat-content">
                <h3><?php echo number_format($stats['stock_out_count']); ?></h3>
                <p>Stock Out</p>
            </div>
            <i class="fas fa-arrow-up stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card red">
            <div class="stat-content">
                <h3><?php echo number_format($stats['adjustment_count']); ?></h3>
                <p>Adjustments</p>
            </div>
            <i class="fas fa-sync stat-icon"></i>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="dashboard-card mb-4">
    <h4><i class="fas fa-filter"></i> Filter Logs</h4>
    <form method="GET" class="row g-3">
        <div class="col-md-3">
            <label class="form-label">Ingredient</label>
            <select name="ingredient" class="form-select">
                <option value="">All Ingredients</option>
                <?php 
                $current_category = '';
                foreach ($ingredients as $item): 
                    if ($current_category !== $item['category']) {
                        if ($current_category !== '') echo '</optgroup>';
                        echo '<optgroup label="' . htmlspecialchars($item['category']) . '">';
                        $current_category = $item['category'];
                    }
                ?>
                    <option value="<?php echo $item['id']; ?>" <?php echo $ingredient_id == $item['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($item['name']); ?>
                    </option>
                <?php 
                endforeach; 
                if ($current_category !== '') echo '</optgroup>';
                ?>
            </select>
        </div>
        
        <div class="col-md-2">
            <label class="form-label">Transaction Type</label>
            <select name="type" class="form-select">
                <option value="all" <?php echo $transaction_type === 'all' ? 'selected' : ''; ?>>All Types</option>
                <option value="stock_in" <?php echo $transaction_type === 'stock_in' ? 'selected' : ''; ?>>Stock In</option>
                <option value="stock_out" <?php echo $transaction_type === 'stock_out' ? 'selected' : ''; ?>>Stock Out</option>
                <option value="adjustment" <?php echo $transaction_type === 'adjustment' ? 'selected' : ''; ?>>Adjustment</option>
            </select>
        </div>
        
        <div class="col-md-2">
            <label class="form-label">Date From</label>
            <input type="date" name="date_from" class="form-control" value="<?php echo htmlspecialchars($date_from ?? ''); ?>">
        </div>
        
        <div class="col-md-2">
            <label class="form-label">Date To</label>
            <input type="date" name="date_to" class="form-control" value="<?php echo htmlspecialchars($date_to ?? ''); ?>">
        </div>
        
        <div class="col-md-3">
            <label class="form-label">&nbsp;</label>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="inventory-logs.php" class="btn btn-secondary">
                    <i class="fas fa-redo"></i> Reset
                </a>
                <a href="inventory.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Logs Table -->
<div class="dashboard-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="fas fa-clipboard-list"></i> Transaction History</h4>
        <button onclick="window.print()" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-print"></i> Print
        </button>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover" id="logsTable">
            <thead>
                <tr>
                    <th>Date & Time</th>
                    <th>Ingredient</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Quantity</th>
                    <th>Notes</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        No transaction logs found.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td>
                        <small>
                            <strong><?php echo date('M d, Y', strtotime($log['created_at'])); ?></strong><br>
                            <?php echo date('h:i A', strtotime($log['created_at'])); ?>
                        </small>
                    </td>
                    <td><strong><?php echo htmlspecialchars($log['ingredient_name'] ?? 'N/A'); ?></strong></td>
                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($log['category'] ?? 'N/A'); ?></span></td>
                    <td>
                        <?php
                        $badge_class = '';
                        $icon = '';
                        switch ($log['transaction_type']) {
                            case 'stock_in':
                                $badge_class = 'bg-success';
                                $icon = 'fa-arrow-down';
                                $label = 'Stock In';
                                break;
                            case 'stock_out':
                                $badge_class = 'bg-warning text-dark';
                                $icon = 'fa-arrow-up';
                                $label = 'Stock Out';
                                break;
                            case 'adjustment':
                                $badge_class = 'bg-info';
                                $icon = 'fa-sync';
                                $label = 'Adjustment';
                                break;
                            default:
                                $badge_class = 'bg-secondary';
                                $icon = 'fa-question';
                                $label = ucfirst($log['transaction_type']);
                        }
                        ?>
                        <span class="badge <?php echo $badge_class; ?>">
                            <i class="fas <?php echo $icon; ?>"></i> <?php echo $label; ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $quantity_class = '';
                        $sign = '';
                        if ($log['transaction_type'] === 'stock_in') {
                            $quantity_class = 'text-success';
                            $sign = '+';
                        } elseif ($log['transaction_type'] === 'stock_out') {
                            $quantity_class = 'text-danger';
                            $sign = '-';
                        }
                        ?>
                        <strong class="<?php echo $quantity_class; ?>">
                            <?php echo $sign . number_format(abs($log['quantity']), 2); ?> <?php echo htmlspecialchars($log['unit'] ?? ''); ?>
                        </strong>
                    </td>
                    <td>
                        <small class="text-muted">
                            <?php echo htmlspecialchars($log['notes'] ?? '-'); ?>
                        </small>
                    </td>
                    <td>
                        <small>
                            <i class="fas fa-user"></i> 
                            <?php echo htmlspecialchars($log['user_name'] ?? 'System'); ?>
                        </small>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if (count($logs) >= 500): ?>
    <div class="alert alert-info mt-3">
        <i class="fas fa-info-circle"></i> Showing the latest 500 transactions. Use filters to narrow down results.
    </div>
    <?php endif; ?>
</div>

<style>
@media print {
    .sidebar, .top-navbar, .btn, .page-header p, .dashboard-stats, .dashboard-card:first-of-type {
        display: none !important;
    }
    
    .main-content {
        margin-left: 0 !important;
        padding: 20px !important;
    }
    
    .dashboard-card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    
    .page-header h1 {
        font-size: 20px !important;
        margin-bottom: 10px !important;
    }
    
    table {
        font-size: 12px !important;
    }
    
    .badge {
        border: 1px solid #000 !important;
    }
}
</style>

<script>
// Initialize DataTable
$(document).ready(function() {
    $('#logsTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 50,
        lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "All"]],
        dom: 'Blfrtip',
        buttons: [
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Export Excel',
                className: 'btn btn-success btn-sm',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6]
                }
            },
            {
                extend: 'csv',
                text: '<i class="fas fa-file-csv"></i> Export CSV',
                className: 'btn btn-info btn-sm',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6]
                }
            }
        ]
    });
});
</script>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
