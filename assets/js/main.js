/**
 * Main JavaScript
 * KOKOK CHICKEN INASAL - Online Ordering System
 */

$(document).ready(function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Auto-dismiss alerts after 10 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 10000);
});

// Cart functionality
const Cart = {
    // Add item to cart
    addItem: function(itemId, quantity = 1) {
        $.ajax({
            url: SITE_URL + '/api/cart-add.php',
            method: 'POST',
            data: {
                item_id: itemId,
                quantity: quantity
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Added to Cart!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    // Update cart UI
                    Cart.updateCartDisplay();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to add item to cart'
                });
            }
        });
    },
    
    // Update cart item quantity
    updateQuantity: function(itemId, quantity) {
        $.ajax({
            url: SITE_URL + '/api/cart-update.php',
            method: 'POST',
            data: {
                item_id: itemId,
                quantity: quantity
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    Cart.updateCartDisplay();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message
                    });
                }
            }
        });
    },
    
    // Remove item from cart
    removeItem: function(itemId) {
        Swal.fire({
            title: 'Remove Item?',
            text: 'Are you sure you want to remove this item from your cart?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, remove it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: SITE_URL + '/api/cart-remove.php',
                    method: 'POST',
                    data: { item_id: itemId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Removed!',
                                text: 'Item removed from cart',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                // Reload page to update cart sidebar
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message || 'Failed to remove item'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to remove item from cart'
                        });
                    }
                });
            }
        });
    },
    
    // Update cart display
    updateCartDisplay: function() {
        location.reload(); // Simple reload for now, can be enhanced with AJAX
    }
};

// Product modal functionality
function showProductModal(itemId) {
    var defaultImg = SITE_URL + '/assets/images/default_menu_image.jpg';
    
    // Reset to default image
    $('#modalProductImage').attr('src', defaultImg);
    
    $.ajax({
        url: SITE_URL + '/api/get-item.php',
        method: 'GET',
        data: { id: itemId },
        dataType: 'json',
        success: function(item) {
            if (item && item.id) {
                $('#modalProductNameText').text(item.name);
                $('#modalProductDescription').text(item.description || 'No description available');
                $('#modalProductPrice').text('₱' + parseFloat(item.price).toFixed(2));
                $('#modalProductImage').attr('src', item.image_url || defaultImg);
                $('#item_id').val(item.id);
                $('#quantity').val(1);
                
                // Show modal
                var modal = new bootstrap.Modal(document.getElementById('productModal'));
                modal.show();
            }
        }
    });
}

// Quantity controls
function increaseQuantity() {
    var input = $('#quantity');
    var value = parseInt(input.val());
    input.val(value + 1);
}

function decreaseQuantity() {
    var input = $('#quantity');
    var value = parseInt(input.val());
    if (value > 1) {
        input.val(value - 1);
    }
}

// Form validation
function validateCheckoutForm() {
    var isValid = true;
    var requiredFields = ['customer_name', 'customer_phone', 'customer_address'];
    
    requiredFields.forEach(function(field) {
        var input = $('[name="' + field + '"]');
        if (input.val().trim() === '') {
            input.addClass('is-invalid');
            isValid = false;
        } else {
            input.removeClass('is-invalid');
        }
    });
    
    return isValid;
}
