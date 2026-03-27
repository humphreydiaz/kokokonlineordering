<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Menu Management';

// Get action from URL
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$item_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch all categories for dropdown
$categories = $pdo->query("SELECT * FROM categories WHERE status = 'active' ORDER BY display_order")->fetchAll();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action_type = isset($_POST['action_type']) ? $_POST['action_type'] : '';
    
    if ($action_type === 'add' || $action_type === 'edit') {
        // Validate inputs
        $category_id = (int)$_POST['category_id'];
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $price = (float)$_POST['price'];
        $stock_quantity = isset($_POST['stock_quantity']) ? (int)$_POST['stock_quantity'] : null;
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        // Automatically set unavailable if stock is 0
        if ($stock_quantity !== null && $stock_quantity <= 0) {
            $is_available = 0;
        }
        
        $errors = [];
        
        if (empty($name)) {
            $errors[] = 'Item name is required';
        }
        if ($category_id <= 0) {
            $errors[] = 'Please select a category';
        }
        if ($price <= 0) {
            $errors[] = 'Price must be greater than 0';
        }
        
        // Handle image upload
        $image_filename = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_result = uploadImage($_FILES['image']);
            if ($upload_result['success']) {
                $image_filename = $upload_result['filename'];
            } else {
                $errors[] = $upload_result['message'];
            }
        }
        
        if (empty($errors)) {
            try {
                if ($action_type === 'add') {
                    // Insert new menu item
                    $stmt = $pdo->prepare("
                        INSERT INTO menu_items (category_id, name, description, price, image, is_available, stock_quantity)
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([$category_id, $name, $description, $price, $image_filename, $is_available, $stock_quantity]);
                    
                    setAlert('Menu item added successfully!', 'success');
                    redirect(SITE_URL . '/admin/menu-management.php');
                } else {
                    // Update existing menu item
                    $item_id = (int)$_POST['item_id'];
                    
                    // Get current image if no new image uploaded
                    if (!$image_filename) {
                        $stmt = $pdo->prepare("SELECT image FROM menu_items WHERE id = ?");
                        $stmt->execute([$item_id]);
                        $current_item = $stmt->fetch();
                        $image_filename = $current_item['image'];
                    } else {
                        // Delete old image if new one uploaded
                        $stmt = $pdo->prepare("SELECT image FROM menu_items WHERE id = ?");
                        $stmt->execute([$item_id]);
                        $current_item = $stmt->fetch();
                        if ($current_item['image']) {
                            deleteImage($current_item['image']);
                        }
                    }
                    
                    $stmt = $pdo->prepare("
                        UPDATE menu_items 
                        SET category_id = ?, name = ?, description = ?, price = ?, image = ?, is_available = ?, stock_quantity = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$category_id, $name, $description, $price, $image_filename, $is_available, $stock_quantity, $item_id]);
                    
                    setAlert('Menu item updated successfully!', 'success');
                    redirect(SITE_URL . '/admin/menu-management.php');
                }
            } catch (PDOException $e) {
                setAlert('Database error: ' . $e->getMessage(), 'danger');
            }
        } else {
            setAlert(implode('<br>', $errors), 'danger');
        }
    }
    
    if ($action_type === 'delete') {
        $item_id = (int)$_POST['item_id'];
        
        try {
            // Check if item is in any orders
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE menu_item_id = ?");
            $stmt->execute([$item_id]);
            $order_count = $stmt->fetchColumn();
            
            if ($order_count > 0) {
                setAlert('Cannot delete this item. It has been ordered ' . $order_count . ' time(s). Consider marking it as unavailable instead.', 'danger');
            } else {
                // Get image filename to delete
                $stmt = $pdo->prepare("SELECT image FROM menu_items WHERE id = ?");
                $stmt->execute([$item_id]);
                $item = $stmt->fetch();
                
                // Delete the menu item
                $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
                $stmt->execute([$item_id]);
                
                // Delete the image file
                if ($item && $item['image']) {
                    deleteImage($item['image']);
                }
                
                setAlert('Menu item deleted successfully!', 'success');
            }
        } catch (PDOException $e) {
            setAlert('Cannot delete this item. It may be referenced in orders.', 'danger');
        }
        
        redirect(SITE_URL . '/admin/menu-management.php');
    }
    
    if ($action_type === 'toggle_availability') {
        $item_id = (int)$_POST['item_id'];
        $is_available = (int)$_POST['is_available'];
        
        $stmt = $pdo->prepare("UPDATE menu_items SET is_available = ? WHERE id = ?");
        $stmt->execute([$is_available, $item_id]);
        
        setAlert('Item availability updated!', 'success');
        redirect(SITE_URL . '/admin/menu-management.php');
    }
}

// Fetch item for editing
$edit_item = null;
if ($action === 'edit' && $item_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$item_id]);
    $edit_item = $stmt->fetch();
    
    if (!$edit_item) {
        setAlert('Menu item not found.', 'danger');
        redirect(SITE_URL . '/admin/menu-management.php');
    }
}

// Fetch all menu items with category names
$filter_category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

$query = "
    SELECT m.*, c.name as category_name 
    FROM menu_items m 
    LEFT JOIN categories c ON m.category_id = c.id 
    WHERE 1=1
";
$params = [];

if ($filter_category > 0) {
    $query .= " AND m.category_id = ?";
    $params[] = $filter_category;
}

if (!empty($search)) {
    $query .= " AND (m.name LIKE ? OR m.description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$query .= " ORDER BY c.display_order, m.name";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$menu_items = $stmt->fetchAll();

include __DIR__ . '/../includes/admin-header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-utensils"></i> Menu Management</h1>
        <p>Add, edit, and manage your menu items</p>
    </div>
    <?php if ($action === 'list'): ?>
    <a href="<?php echo SITE_URL; ?>/admin/menu-management.php?action=add" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Add New Item
    </a>
    <?php endif; ?>
</div>

<?php displayAlert(); ?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<!-- Add/Edit Form -->
<div class="dashboard-card">
    <h4>
        <i class="fas <?php echo $action === 'add' ? 'fa-plus' : 'fa-edit'; ?>"></i>
        <?php echo $action === 'add' ? 'Add New Menu Item' : 'Edit Menu Item'; ?>
    </h4>
    
    <form method="POST" enctype="multipart/form-data" class="mt-4">
        <input type="hidden" name="action_type" value="<?php echo $action; ?>">
        <?php if ($action === 'edit'): ?>
        <input type="hidden" name="item_id" value="<?php echo $edit_item['id']; ?>">
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="name" class="form-label">Item Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required
                           value="<?php echo $edit_item ? htmlspecialchars($edit_item['name']) : ''; ?>">
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"
                                    <?php echo ($edit_item && $edit_item['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="price" class="form-label">Price (<?php echo CURRENCY_SYMBOL; ?>) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required
                                   value="<?php echo $edit_item ? $edit_item['price'] : ''; ?>">
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?php echo $edit_item ? htmlspecialchars($edit_item['description']) : ''; ?></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="stock_quantity" class="form-label">Stock Quantity</label>
                            <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" min="0"
                                   value="<?php echo $edit_item ? $edit_item['stock_quantity'] : ''; ?>">
                            <small class="text-muted">Leave empty for unlimited stock</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Availability</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="is_available" name="is_available"
                                    <?php echo (!$edit_item || $edit_item['is_available']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_available">Item is available for ordering</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="image" class="form-label">Item Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                    <small class="text-muted">Max size: 5MB. Allowed: JPG, PNG, GIF, WebP</small>
                </div>
                
                <div class="image-preview mt-3" id="imagePreview">
                    <?php if ($edit_item && $edit_item['image']): ?>
                    <img src="<?php echo UPLOAD_URL . $edit_item['image']; ?>" alt="Current Image" class="img-fluid rounded">
                    <p class="text-muted mt-2 small">Current image</p>
                    <?php else: ?>
                    <div class="placeholder-image">
                        <i class="fas fa-image fa-3x text-muted"></i>
                        <p class="text-muted mt-2">No image selected</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <hr>
        
        <div class="d-flex justify-content-between">
            <a href="<?php echo SITE_URL; ?>/admin/menu-management.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Add Item' : 'Update Item'; ?>
            </button>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="img-fluid rounded">
                                 <p class="text-muted mt-2 small">New image preview</p>`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php else: ?>
<!-- Menu Items List -->
<div class="dashboard-card">
    <!-- Filters -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control" name="search" placeholder="Search items..."
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo $filter_category == $cat['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($cat['name']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-filter"></i> Filter
            </button>
        </div>
        <?php if ($filter_category || $search): ?>
        <div class="col-md-2">
            <a href="<?php echo SITE_URL; ?>/admin/menu-management.php" class="btn btn-outline-secondary w-100">
                <i class="fas fa-times"></i> Clear
            </a>
        </div>
        <?php endif; ?>
    </form>
    
    <!-- Summary -->
    <div class="mb-3">
        <span class="badge bg-primary"><?php echo count($menu_items); ?> items</span>
        <?php if ($filter_category || $search): ?>
        <span class="text-muted">
            (filtered<?php echo $filter_category ? ' by category' : ''; ?><?php echo $search ? ' by "' . htmlspecialchars($search) . '"' : ''; ?>)
        </span>
        <?php endif; ?>
    </div>
    
    <?php if (empty($menu_items)): ?>
    <div class="text-center py-5">
        <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
        <p class="text-muted">No menu items found</p>
        <a href="<?php echo SITE_URL; ?>/admin/menu-management.php?action=add" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Your First Item
        </a>
    </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover" id="menuTable">
            <thead>
                <tr>
                    <th style="width: 70px;">Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($menu_items as $item): ?>
                <tr>
                    <td>
                        <?php if ($item['image']): ?>
                        <img src="<?php echo UPLOAD_URL . $item['image']; ?>" alt="" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                        <?php else: ?>
                        <img src="<?php echo SITE_URL; ?>/assets/images/default_menu_image.jpg" alt="" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                        <?php endif; ?>
                    </td>
                    <td>
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                        <?php if ($item['description']): ?>
                        <br><small class="text-muted"><?php echo htmlspecialchars(substr($item['description'], 0, 50)); ?><?php echo strlen($item['description']) > 50 ? '...' : ''; ?></small>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($item['category_name']); ?></span></td>
                    <td><strong><?php echo formatPrice($item['price']); ?></strong></td>
                    <td>
                        <?php if ($item['stock_quantity'] !== null): ?>
                            <?php if ($item['stock_quantity'] <= 10): ?>
                            <span class="badge bg-danger"><?php echo $item['stock_quantity']; ?></span>
                            <?php else: ?>
                            <span class="badge bg-info"><?php echo $item['stock_quantity']; ?></span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">∞</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="POST" class="d-inline">
                            <input type="hidden" name="action_type" value="toggle_availability">
                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                            <input type="hidden" name="is_available" value="<?php echo $item['is_available'] ? 0 : 1; ?>">
                            <button type="submit" class="btn btn-sm <?php echo $item['is_available'] ? 'btn-success' : 'btn-secondary'; ?>">
                                <?php echo $item['is_available'] ? 'Available' : 'Unavailable'; ?>
                            </button>
                        </form>
                    </td>
                    <td>
                        <a href="<?php echo SITE_URL; ?>/admin/menu-management.php?action=edit&id=<?php echo $item['id']; ?>" 
                           class="btn btn-sm btn-info" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger" title="Delete"
                                onclick="confirmDelete(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars(addslashes($item['name'])); ?>')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle text-danger"></i> Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete <strong id="deleteItemName"></strong>?</p>
                <p class="text-danger small">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <form method="POST" id="deleteForm">
                    <input type="hidden" name="action_type" value="delete">
                    <input type="hidden" name="item_id" id="deleteItemId">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(itemId, itemName) {
    document.getElementById('deleteItemId').value = itemId;
    document.getElementById('deleteItemName').textContent = itemName;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Initialize DataTable
$(document).ready(function() {
    if ($.fn.DataTable) {
        $('#menuTable').DataTable({
            pageLength: 25,
            order: [[2, 'asc'], [1, 'asc']],
            columnDefs: [
                { orderable: false, targets: [0, 6] }
            ]
        });
    }
});
</script>
<?php endif; ?>

<style>
.image-preview {
    text-align: center;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    min-height: 200px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.image-preview img {
    max-height: 200px;
    object-fit: contain;
}
.placeholder-image {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
</style>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
