/**
 * Admin Panel JavaScript
 */

// SITE_URL is now defined in admin-header.php from PHP

$(document).ready(function() {
    // Sidebar Toggle
    $('#sidebarToggle').click(function() {
        $('#sidebar').toggleClass('active');
    });
    
    // Initialize DataTables
    if ($('.data-table').length) {
        $('.data-table').DataTable({
            pageLength: 25,
            order: [[0, 'desc']],
            columnDefs: [
                { orderable: false, searchable: false, targets: -1 }
            ],
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries"
            }
        });
    }
    
    // Event delegation for View Order button (works with DataTables)
    $(document).on('click', '.btn-view-order, .btn-view-order *', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var btn = $(this).closest('.btn-view-order');
        var orderId = btn.data('order-id');
        if (orderId) {
            window.location.href = SITE_URL + '/admin/order-details.php?id=' + orderId;
        }
    });

    // Event delegation for Print Order button (works with DataTables)
    $(document).on('click', '.btn-print-order, .btn-print-order *', function(e) {
        e.preventDefault();
        e.stopPropagation();
        var btn = $(this).closest('.btn-print-order');
        var orderId = btn.data('order-id');
        if (orderId) {
            window.open(SITE_URL + '/staff/print-order.php?id=' + orderId, '_blank');
        }
    });

    // Event delegation for Status Select (works with DataTables)
    $(document).on('change', '.status-select', function() {
        var orderId = $(this).data('order-id');
        var newStatus = $(this).val();
        updateOrderStatus(orderId, newStatus);
    });

    // Auto-refresh dashboard stats every 30 seconds
    if ($('.dashboard-stats').length) {
        setInterval(refreshDashboardStats, 30000);
    }
});

// Refresh dashboard statistics
function refreshDashboardStats() {
    $.ajax({
        url: SITE_URL + '/admin/api/get-dashboard-stats.php',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                updateStats(data.stats);
            }
        }
    });
}

// Update statistics on dashboard
function updateStats(stats) {
    $('.total-orders-count').text(stats.total_orders || 0);
    $('.pending-orders-count').text(stats.pending_orders || 0);
    $('.today-revenue').text('₱' + (stats.today_revenue || 0));
    $('.total-customers').text(stats.total_customers || 0);
}

// Update order status (Admin)
function updateOrderStatus(orderId, newStatus) {
    Swal.fire({
        title: 'Update Order Status?',
        text: `Change status to: ${newStatus}`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, update it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: SITE_URL + '/admin/api/update-order-status.php',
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

// Delete menu item
function deleteMenuItem(itemId, itemName) {
    Swal.fire({
        title: 'Delete Menu Item?',
        text: `Are you sure you want to delete "${itemName}"? This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: SITE_URL + '/admin/api/delete-menu-item.php',
                method: 'POST',
                data: { item_id: itemId },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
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
                    Swal.fire('Error', 'Failed to delete menu item', 'error');
                }
            });
        }
    });
}

// Toggle item availability
function toggleAvailability(itemId) {
    $.ajax({
        url: SITE_URL + '/admin/api/toggle-availability.php',
        method: 'POST',
        data: { item_id: itemId },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                });
                setTimeout(() => location.reload(), 1500);
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        }
    });
}

// Print order
function printOrder(orderId) {
    window.open(SITE_URL + '/staff/print-order.php?id=' + orderId, '_blank');
}

// View order details
function viewOrderDetails(orderId) {
    console.log('viewOrderDetails called with orderId:', orderId);
    console.log('Redirecting to:', SITE_URL + '/admin/order-details.php?id=' + orderId);
    window.location.href = SITE_URL + '/admin/order-details.php?id=' + orderId;
}

// Format currency
function formatCurrency(amount) {
    return '₱' + parseFloat(amount).toFixed(2);
}

// Show loading overlay
function showLoading() {
    $('body').append('<div class="loading-overlay"><div class="spinner"></div></div>');
}

// Hide loading overlay
function hideLoading() {
    $('.loading-overlay').remove();
}
