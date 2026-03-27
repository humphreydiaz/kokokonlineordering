<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireStaff();

$page_title = 'Order Management';

// Get filter status
$filter_status = isset($_GET['status']) ? sanitize($_GET['status']) : '';

// Fetch order statistics
$stats = [
    'pending' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
    'processing' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'processing'")->fetchColumn(),
    'ready' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'ready'")->fetchColumn(),
    'completed' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'completed' AND DATE(created_at) = CURDATE()")->fetchColumn()
];

// Fetch orders
$query = "
    SELECT o.*, COUNT(oi.id) as item_count
    FROM orders o
    LEFT JOIN order_items oi ON o.id = oi.order_id
";

if (!empty($filter_status)) {
    $query .= " WHERE o.status = :status";
}

$query .= " GROUP BY o.id ORDER BY o.created_at DESC";

$stmt = $pdo->prepare($query);
if (!empty($filter_status)) {
    $stmt->execute(['status' => $filter_status]);
} else {
    $stmt->execute();
}
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Staff Portal - <?php echo SITE_NAME; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/staff.css?v=<?php echo time(); ?>">
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary" id="staffNavbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>/staff/">
                <i class="fas fa-cash-register"></i> KOKOK Staff Portal
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo SITE_URL; ?>/staff/">
                            <i class="fas fa-list"></i> Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/staff/new-order.php">
                            <i class="fas fa-plus-circle"></i> New Order
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user"></i> <?php echo isset($_SESSION['full_name']) ? htmlspecialchars($_SESSION['full_name']) : 'User'; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if (isAdmin()): ?>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/admin/">
                                <i class="fas fa-cog"></i> Admin Panel
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>/staff/logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="stats-sticky-wrapper" id="statsWrapper">
        <div class="container-fluid">
            <div class="row">
                <!-- Statistics Cards -->
                <div class="col-md-3">
                    <div class="stats-card pending">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="number"><?php echo $stats['pending']; ?></div>
                                <div class="label">Pending Orders</div>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card processing">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="number"><?php echo $stats['processing']; ?></div>
                                <div class="label">Processing</div>
                            </div>
                            <div class="icon">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card ready">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="number"><?php echo $stats['ready']; ?></div>
                                <div class="label">Ready for Pickup</div>
                            </div>
                            <div class="icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card completed">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="number"><?php echo $stats['completed']; ?></div>
                                <div class="label">Completed Today</div>
                            </div>
                            <div class="icon">
                                <i class="fas fa-trophy"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Spacer to push content below fixed navbar + stats -->
    <div id="statsSpacer"></div>

    <div class="container-fluid">
        <!-- Filter Bar -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="filter-bar">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0"><i class="fas fa-filter"></i> Filter Orders</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="window.location.reload();">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                    <div class="filter-tabs">
                        <a href="<?php echo SITE_URL; ?>/staff/index.php" class="filter-tab <?php echo empty($filter_status) ? 'active' : ''; ?>">
                            All Orders
                        </a>
                        <a href="<?php echo SITE_URL; ?>/staff/index.php?status=pending" class="filter-tab <?php echo $filter_status === 'pending' ? 'active' : ''; ?>">
                            Pending
                        </a>
                        <a href="<?php echo SITE_URL; ?>/staff/index.php?status=processing" class="filter-tab <?php echo $filter_status === 'processing' ? 'active' : ''; ?>">
                            Processing
                        </a>
                        <a href="<?php echo SITE_URL; ?>/staff/index.php?status=ready" class="filter-tab <?php echo $filter_status === 'ready' ? 'active' : ''; ?>">
                            Ready
                        </a>
                        <a href="<?php echo SITE_URL; ?>/staff/index.php?status=completed" class="filter-tab <?php echo $filter_status === 'completed' ? 'active' : ''; ?>">
                            Completed
                        </a>
                        <a href="<?php echo SITE_URL; ?>/staff/index.php?status=cancelled" class="filter-tab <?php echo $filter_status === 'cancelled' ? 'active' : ''; ?>">
                            Cancelled
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders List -->
        <div class="row mt-4">
            <div class="col-12">
                <?php if (empty($orders)): ?>
                    <div class="alert alert-info text-center py-5">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <h4>No orders found</h4>
                        <p>There are no orders matching your filter criteria.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <div class="order-card" id="order-<?php echo $order['id']; ?>">
                        <div class="order-header">
                            <div>
                                <div class="order-number">
                                    <i class="fas fa-receipt"></i> <?php echo htmlspecialchars($order['order_number'] ?? ''); ?>
                                </div>
                                <div class="order-time">
                                    <i class="far fa-clock"></i> <?php echo formatDateTime($order['created_at']); ?>
                                </div>
                            </div>
                            <div>
                                <span class="badge <?php echo getStatusBadgeClass($order['status']); ?> badge-status">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="customer-info">
                            <p class="mb-1">
                                <i class="fas fa-user"></i> 
                                <strong><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></strong>
                            </p>
                        </div>
                        
                        <div class="order-items">
                            <strong><i class="fas fa-shopping-bag"></i> Items: <?php echo $order['item_count']; ?></strong>
                        </div>
                        
                        <div class="order-total">
                            Total: <?php echo formatPrice($order['total_amount']); ?>
                        </div>
                        
                        <div class="order-actions">
                            <?php if ($order['status'] === 'pending'): ?>
                                <button type="button" class="btn btn-primary btn-sm" onclick="showPaymentModal(<?php echo $order['id']; ?>, <?php echo $order['total_amount']; ?>)">
                                    <i class="fas fa-play"></i> Start Processing
                                </button>
                            <?php elseif ($order['status'] === 'processing'): ?>
                                <button type="button" class="btn btn-success btn-sm" onclick="updateStatus(<?php echo $order['id']; ?>, 'ready')">
                                    <i class="fas fa-check"></i> Mark Ready
                                </button>
                            <?php elseif ($order['status'] === 'ready'): ?>
                                <button type="button" class="btn btn-success btn-sm" onclick="updateStatus(<?php echo $order['id']; ?>, 'completed')">
                                    <i class="fas fa-check-double"></i> Complete
                                </button>
                            <?php endif; ?>
                            
                            <?php if ($order['status'] !== 'completed' && $order['status'] !== 'cancelled'): ?>
                                <button type="button" class="btn btn-danger btn-sm" onclick="updateStatus(<?php echo $order['id']; ?>, 'cancelled')">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            <?php endif; ?>
                            
                            <button type="button" class="btn btn-info btn-sm" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                                <i class="fas fa-eye"></i> View Details
                            </button>
                            
                            <button type="button" class="btn btn-secondary btn-sm" onclick="printOrder(<?php echo $order['id']; ?>)">
                                <i class="fas fa-print"></i> Print Receipt
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="paymentModalLabel"><i class="fas fa-money-bill-wave"></i> Accept Payment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="paymentOrderId">
                    <div class="mb-3 text-center">
                        <h6>Total Amount Due</h6>
                        <h2 class="text-danger" id="paymentTotalDisplay">₱0.00</h2>
                    </div>
                    <div class="mb-3">
                        <label for="amountTendered" class="form-label fw-bold">Cash Tendered by Customer</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text">₱</span>
                            <input type="number" class="form-control" id="amountTendered" placeholder="0.00" min="0" step="0.01" oninput="calculateChange()">
                        </div>
                    </div>
                    <div class="mb-3 text-center" id="changeSection" style="display:none;">
                        <h6>Change</h6>
                        <h2 class="text-success" id="changeDisplay">₱0.00</h2>
                    </div>
                    <div id="insufficientWarning" class="alert alert-danger text-center" style="display:none;">
                        <i class="fas fa-exclamation-triangle"></i> Insufficient amount!
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmPaymentBtn" onclick="confirmPayment()" disabled>
                        <i class="fas fa-check"></i> Confirm & Start Processing
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
    const SITE_URL = '<?php echo SITE_URL; ?>';
    let paymentTotal = 0;

    // Make navbar and stats cards fixed at top
    (function() {
        var navbar = document.getElementById('staffNavbar');
        var statsWrapper = document.getElementById('statsWrapper');
        var spacer = document.getElementById('statsSpacer');

        navbar.style.position = 'fixed';
        navbar.style.top = '0';
        navbar.style.left = '0';
        navbar.style.right = '0';
        navbar.style.zIndex = '1030';

        var navHeight = navbar.offsetHeight;

        statsWrapper.style.position = 'fixed';
        statsWrapper.style.top = navHeight + 'px';
        statsWrapper.style.left = '0';
        statsWrapper.style.right = '0';
        statsWrapper.style.zIndex = '1020';
        statsWrapper.style.background = '#f8f9fa';
        statsWrapper.style.paddingTop = '10px';
        statsWrapper.style.paddingBottom = '5px';
        statsWrapper.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';

        var statsHeight = statsWrapper.offsetHeight;
        spacer.style.height = (navHeight + statsHeight) + 'px';
    })();

    function viewOrderDetails(orderId) {
        window.location.href = SITE_URL + '/staff/order-details.php?id=' + orderId;
    }

    function printOrder(orderId) {
        window.open(SITE_URL + '/staff/print-order.php?id=' + orderId, '_blank');
    }

    function showPaymentModal(orderId, totalAmount) {
        paymentTotal = parseFloat(totalAmount);
        document.getElementById('paymentOrderId').value = orderId;
        document.getElementById('paymentTotalDisplay').textContent = '₱' + paymentTotal.toFixed(2);
        document.getElementById('amountTendered').value = '';
        document.getElementById('changeSection').style.display = 'none';
        document.getElementById('insufficientWarning').style.display = 'none';
        document.getElementById('confirmPaymentBtn').disabled = true;
        var modal = new bootstrap.Modal(document.getElementById('paymentModal'));
        modal.show();
    }

    function calculateChange() {
        var tendered = parseFloat(document.getElementById('amountTendered').value) || 0;
        var change = tendered - paymentTotal;
        if (tendered > 0 && tendered >= paymentTotal) {
            document.getElementById('changeSection').style.display = 'block';
            document.getElementById('changeDisplay').textContent = '₱' + change.toFixed(2);
            document.getElementById('insufficientWarning').style.display = 'none';
            document.getElementById('confirmPaymentBtn').disabled = false;
        } else if (tendered > 0) {
            document.getElementById('changeSection').style.display = 'none';
            document.getElementById('insufficientWarning').style.display = 'block';
            document.getElementById('confirmPaymentBtn').disabled = true;
        } else {
            document.getElementById('changeSection').style.display = 'none';
            document.getElementById('insufficientWarning').style.display = 'none';
            document.getElementById('confirmPaymentBtn').disabled = true;
        }
    }

    function confirmPayment() {
        var orderId = document.getElementById('paymentOrderId').value;
        var tendered = parseFloat(document.getElementById('amountTendered').value) || 0;
        var change = tendered - paymentTotal;

        bootstrap.Modal.getInstance(document.getElementById('paymentModal')).hide();

        $.ajax({
            url: SITE_URL + '/staff/api/update-order-status.php',
            method: 'POST',
            data: {
                order_id: orderId,
                status: 'processing',
                amount_tendered: tendered.toFixed(2),
                change_amount: change.toFixed(2)
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Accepted!',
                        html: 'Change: <strong>₱' + change.toFixed(2) + '</strong>',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(function() {
                        window.location.reload();
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', status, error);
                Swal.fire('Error', 'Failed to update order status. Please try again.', 'error');
            }
        });
    }
    
    function updateStatus(orderId, newStatus) {
        Swal.fire({
            title: 'Update Order Status?',
            text: 'Change status to: ' + newStatus,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#007bff',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, update it!'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: SITE_URL + '/staff/api/update-order-status.php',
                    method: 'POST',
                    data: {
                        order_id: orderId,
                        status: newStatus
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Status Updated!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            }).then(function() {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        Swal.fire('Error', 'Failed to update order status. Please try again.', 'error');
                    }
                });
            }
        });
    }
    </script>
</body>
</html>
