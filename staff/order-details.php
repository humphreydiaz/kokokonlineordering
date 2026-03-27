<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireStaff();

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    redirect(SITE_URL . '/staff/');
}

// Fetch order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    redirect(SITE_URL . '/staff/');
}

// Fetch order items
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();

// Fetch order statistics
$stats = [
    'pending'    => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(),
    'processing' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'processing'")->fetchColumn(),
    'ready'      => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'ready'")->fetchColumn(),
    'completed'  => $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'completed' AND DATE(created_at) = CURDATE()")->fetchColumn()
];

$page_title = 'Order Details - ' . $order['order_number'];
include __DIR__ . '/../includes/staff-header.php';
?>

<!-- Statistics Cards -->
<div class="stats-sticky-wrapper" id="statsWrapper">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3">
                <div class="stats-card pending">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="number"><?php echo $stats['pending']; ?></div>
                            <div class="label">Pending Orders</div>
                        </div>
                        <div class="icon"><i class="fas fa-clock"></i></div>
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
                        <div class="icon"><i class="fas fa-sync-alt"></i></div>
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
                        <div class="icon"><i class="fas fa-check-circle"></i></div>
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
                        <div class="icon"><i class="fas fa-trophy"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Spacer to push content below fixed stats -->
<div id="statsSpacer"></div>

<div class="row mt-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>
                <a href="<?php echo SITE_URL; ?>/staff/" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                Order Details
            </h3>
            <button onclick="window.print()" class="btn btn-secondary no-print">
                <i class="fas fa-print"></i> Print Receipt
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-receipt"></i> Order #<?php echo htmlspecialchars($order['order_number']); ?>
                </h5>
            </div>
            <div class="card-body">
                <!-- Order Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Order Date:</strong><br>
                        <?php echo formatDateTime($order['created_at']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong><br>
                        <span class="badge <?php echo getStatusBadgeClass($order['status']); ?> badge-status">
                            <?php echo ucfirst($order['status']); ?>
                        </span></p>
                        <?php if (!empty($order['discount_type']) && $order['discount_type'] !== 'none'): ?>
                        <p><span class="badge bg-success">
                            <?php echo $order['discount_type'] === 'pwd' ? 'PWD' : 'Senior Citizen'; ?> Discount Applied
                        </span></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <hr>
                
                <!-- Customer Info -->
                <h6 class="mb-3"><i class="fas fa-user"></i> Customer Information</h6>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p class="mb-2"><strong>Name:</strong><br>
                        <?php echo htmlspecialchars($order['customer_name'] ?? ''); ?></p>
                        <?php if (!empty($order['customer_email'])): ?>
                        <p class="mb-2"><strong>Email:</strong><br>
                        <?php echo htmlspecialchars($order['customer_email']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (!empty($order['special_instructions'])): ?>
                <div class="alert alert-info">
                    <strong><i class="fas fa-sticky-note"></i> Special Instructions:</strong><br>
                    <?php echo nl2br(htmlspecialchars($order['special_instructions'])); ?>
                </div>
                <?php endif; ?>
                
                <hr>
                
                <!-- Order Items -->
                <h6 class="mb-3"><i class="fas fa-list"></i> Order Items</h6>
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Item</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                            <td class="text-center"><?php echo $item['quantity']; ?></td>
                            <td class="text-end"><?php echo formatPrice($item['price']); ?></td>
                            <td class="text-end fw-bold"><?php echo formatPrice($item['subtotal']); ?></td>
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
                        <tr class="table-success">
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
                        <tr class="table-active">
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td class="text-end">
                                <strong class="text-danger h5"><?php echo formatPrice($order['total_amount']); ?></strong>
                            </td>
                        </tr>
                        <?php if (!empty($order['amount_tendered'])): ?>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Cash Tendered:</strong></td>
                            <td class="text-end">
                                <strong class="h6"><?php echo formatPrice($order['amount_tendered']); ?></strong>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end"><strong>Change:</strong></td>
                            <td class="text-end">
                                <strong class="text-success h6"><?php echo formatPrice($order['change_amount']); ?></strong>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card no-print">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="fas fa-cog"></i> Order Actions</h5>
            </div>
            <div class="card-body">
                <?php if ($order['status'] === 'pending'): ?>
                    <button class="btn btn-primary w-100 mb-2" 
                            onclick="showPaymentModal(<?php echo $order['id']; ?>, <?php echo $order['total_amount']; ?>)">
                        <i class="fas fa-money-bill-wave"></i> Accept Payment & Start Processing
                    </button>
                <?php elseif ($order['status'] === 'processing'): ?>
                    <button class="btn btn-success w-100 mb-2" 
                            onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'ready')">
                        <i class="fas fa-check"></i> Mark as Ready
                    </button>
                <?php elseif ($order['status'] === 'ready'): ?>
                    <button class="btn btn-success w-100 mb-2" 
                            onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'completed')">
                        <i class="fas fa-check-double"></i> Complete Order
                    </button>
                <?php endif; ?>
                
                <?php if ($order['status'] !== 'completed' && $order['status'] !== 'cancelled'): ?>
                    <button class="btn btn-danger w-100 mb-2" 
                            onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'cancelled')">
                        <i class="fas fa-times"></i> Cancel Order
                    </button>
                <?php endif; ?>
                
                <hr>
                
                <button class="btn btn-secondary w-100 mb-2" onclick="printOrder(<?php echo $order['id']; ?>)">
                    <i class="fas fa-print"></i> Print Receipt
                </button>
                
                <a href="<?php echo SITE_URL; ?>/staff/" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Order Timeline</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <i class="fas fa-circle text-success"></i>
                        <strong>Order Placed</strong><br>
                        <small><?php echo formatDateTime($order['created_at']); ?></small>
                    </div>
                    <?php if ($order['status'] !== 'pending'): ?>
                    <div class="timeline-item">
                        <i class="fas fa-circle text-info"></i>
                        <strong>Processing</strong><br>
                        <small><?php echo formatDateTime($order['updated_at']); ?></small>
                    </div>
                    <?php endif; ?>
                    <?php if ($order['status'] === 'ready' || $order['status'] === 'completed'): ?>
                    <div class="timeline-item">
                        <i class="fas fa-circle text-primary"></i>
                        <strong>Ready</strong><br>
                        <small><?php echo formatDateTime($order['updated_at']); ?></small>
                    </div>
                    <?php endif; ?>
                    <?php if ($order['status'] === 'completed'): ?>
                    <div class="timeline-item">
                        <i class="fas fa-check-circle text-success"></i>
                        <strong>Completed</strong><br>
                        <small><?php echo formatDateTime($order['updated_at']); ?></small>
                    </div>
                    <?php endif; ?>
                    <?php if ($order['status'] === 'cancelled'): ?>
                    <div class="timeline-item">
                        <i class="fas fa-times-circle text-danger"></i>
                        <strong>Cancelled</strong><br>
                        <small><?php echo formatDateTime($order['updated_at']); ?></small>
                    </div>
                    <?php endif; ?>
                </div>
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
.timeline-item i {
    position: absolute;
    left: -30px;
    top: 0;
}
.timeline-item:not(:last-child):before {
    content: '';
    position: absolute;
    left: -26px;
    top: 10px;
    width: 2px;
    height: calc(100% - 10px);
    background: #dee2e6;
}
</style>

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

function updateOrderStatus(orderId, newStatus) {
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
                data: { order_id: orderId, status: newStatus },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Status Updated!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(function() { location.reload(); });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to update order status. Please try again.', 'error');
                }
            });
        }
    });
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
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Failed to update order status', 'error');
        }
    });
}
</script>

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

<?php include __DIR__ . '/../includes/staff-footer.php'; ?>
