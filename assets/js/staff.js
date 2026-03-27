/**
 * Staff Interface JavaScript
 */

// SITE_URL is defined in the PHP page before this script is loaded

// Auto-refresh orders every 30 seconds
let autoRefreshInterval;

$(document).ready(function() {
    // Initialize DataTables
    if ($('#ordersTable').length) {
        $('#ordersTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 25,
            language: {
                search: "Search orders:",
                lengthMenu: "Show _MENU_ orders per page"
            }
        });
    }
    
    // Start auto-refresh
    startAutoRefresh();
    
    // Play sound on new order (optional)
    checkForNewOrders();
});

// Update order status
function updateOrderStatus(orderId, newStatus) {
    Swal.fire({
        title: 'Update Order Status?',
        text: `Change status to: ${newStatus}`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#007bff',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, update it!'
    }).then((result) => {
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
                            timer: 2000,
                            showConfirmButton: false
                        });
                        setTimeout(() => location.reload(), 2000);
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to update order status', 'error');
                }
            });
        }
    });
}

// Print order receipt
function printOrder(orderId) {
    window.open(SITE_URL + '/staff/print-order.php?id=' + orderId, '_blank');
}

// View order details
function viewOrderDetails(orderId) {
    window.location.href = SITE_URL + '/staff/order-details.php?id=' + orderId;
}

// Start auto-refresh
function startAutoRefresh() {
    autoRefreshInterval = setInterval(function() {
        // Refresh order counts and check for new orders
        $.ajax({
            url: SITE_URL + '/staff/api/get-order-counts.php',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.success) {
                    updateOrderCounts(data.counts);
                }
            }
        });
    }, 30000); // 30 seconds
}

// Update order count badges
function updateOrderCounts(counts) {
    $('.pending-count').text(counts.pending || 0);
    $('.processing-count').text(counts.processing || 0);
    $('.ready-count').text(counts.ready || 0);
    $('.completed-count').text(counts.completed || 0);
}

// Check for new orders
function checkForNewOrders() {
    let lastOrderCount = 0;
    
    setInterval(function() {
        $.ajax({
            url: SITE_URL + '/staff/api/get-order-counts.php',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                if (data.success && data.counts.pending > lastOrderCount && lastOrderCount > 0) {
                    // New order notification
                    showNotification('New Order!', 'You have a new order');
                    playNotificationSound();
                }
                lastOrderCount = data.counts.pending;
            }
        });
    }, 15000); // Check every 15 seconds
}

// Show browser notification
function showNotification(title, message) {
    if ('Notification' in window && Notification.permission === 'granted') {
        new Notification(title, {
            body: message,
            icon: SITE_URL + '/assets/images/logo/icon.png'
        });
    }
}

// Play notification sound
function playNotificationSound() {
    const audio = new Audio(SITE_URL + '/assets/sounds/notification.mp3');
    audio.play().catch(e => console.log('Audio play failed:', e));
}

// Request notification permission
if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}

// Filter orders by status
function filterOrders(status) {
    window.location.href = SITE_URL + '/staff/index.php?status=' + status;
}

// Clear all filters
function clearFilters() {
    window.location.href = SITE_URL + '/staff/index.php';
}
