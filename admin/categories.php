<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Category Management';

// Get action from URL
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action_type = isset($_POST['action_type']) ? $_POST['action_type'] : '';
    
    if ($action_type === 'add' || $action_type === 'edit') {
        // Validate inputs
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $display_order = (int)$_POST['display_order'];
        $status = isset($_POST['status']) ? sanitize($_POST['status']) : 'active';
        
        $errors = [];
        
        if (empty($name)) {
            $errors[] = 'Category name is required';
        }
        if ($display_order < 0) {
            $errors[] = 'Display order must be a positive number';
        }
        if (!in_array($status, ['active', 'inactive'])) {
            $errors[] = 'Invalid status';
        }
        
        // Check for duplicate name
        if ($action_type === 'add') {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ?");
            $stmt->execute([$name]);
            if ($stmt->fetchColumn() > 0) {
                $errors[] = 'A category with this name already exists';
            }
        } else {
            $category_id = (int)$_POST['category_id'];
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE name = ? AND id != ?");
            $stmt->execute([$name, $category_id]);
            if ($stmt->fetchColumn() > 0) {
                $errors[] = 'A category with this name already exists';
            }
        }
        
        if (empty($errors)) {
            try {
                if ($action_type === 'add') {
                    // Insert new category
                    $stmt = $pdo->prepare("
                        INSERT INTO categories (name, description, display_order, status)
                        VALUES (?, ?, ?, ?)
                    ");
                    $stmt->execute([$name, $description, $display_order, $status]);
                    
                    setAlert('Category added successfully!', 'success');
                    redirect(SITE_URL . '/admin/categories.php');
                } else {
                    // Update existing category
                    $stmt = $pdo->prepare("
                        UPDATE categories 
                        SET name = ?, description = ?, display_order = ?, status = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$name, $description, $display_order, $status, $category_id]);
                    
                    setAlert('Category updated successfully!', 'success');
                    redirect(SITE_URL . '/admin/categories.php');
                }
            } catch (PDOException $e) {
                setAlert('Database error: ' . $e->getMessage(), 'danger');
            }
        } else {
            setAlert(implode('<br>', $errors), 'danger');
        }
    }
    
    if ($action_type === 'delete') {
        $category_id = (int)$_POST['category_id'];
        
        try {
            // Check if category has menu items
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM menu_items WHERE category_id = ?");
            $stmt->execute([$category_id]);
            $item_count = $stmt->fetchColumn();
            
            if ($item_count > 0) {
                setAlert('Cannot delete this category. It has ' . $item_count . ' menu item(s). Please move or delete them first.', 'danger');
            } else {
                // Delete the category
                $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->execute([$category_id]);
                
                setAlert('Category deleted successfully!', 'success');
            }
        } catch (PDOException $e) {
            setAlert('Cannot delete this category. It may be referenced by menu items.', 'danger');
        }
        
        redirect(SITE_URL . '/admin/categories.php');
    }
    
    if ($action_type === 'toggle_status') {
        $category_id = (int)$_POST['category_id'];
        $new_status = $_POST['new_status'] === 'active' ? 'active' : 'inactive';
        
        $stmt = $pdo->prepare("UPDATE categories SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $category_id]);
        
        setAlert('Category status updated!', 'success');
        redirect(SITE_URL . '/admin/categories.php');
    }
    
    if ($action_type === 'reorder') {
        $order_data = json_decode($_POST['order_data'], true);
        
        if ($order_data) {
            try {
                $pdo->beginTransaction();
                
                foreach ($order_data as $item) {
                    $stmt = $pdo->prepare("UPDATE categories SET display_order = ? WHERE id = ?");
                    $stmt->execute([$item['order'], $item['id']]);
                }
                
                $pdo->commit();
                echo json_encode(['success' => true]);
            } catch (PDOException $e) {
                $pdo->rollBack();
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            }
            exit;
        }
    }
}

// Fetch category for editing
$edit_category = null;
if ($action === 'edit' && $category_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    $edit_category = $stmt->fetch();
    
    if (!$edit_category) {
        setAlert('Category not found.', 'danger');
        redirect(SITE_URL . '/admin/categories.php');
    }
}

// Fetch all categories with item counts
$stmt = $pdo->query("
    SELECT c.*, COUNT(m.id) as item_count
    FROM categories c
    LEFT JOIN menu_items m ON c.id = m.category_id
    GROUP BY c.id
    ORDER BY c.display_order, c.name
");
$categories = $stmt->fetchAll();

include __DIR__ . '/../includes/admin-header.php';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1><i class="fas fa-th-large"></i> Category Management</h1>
        <p>Organize your menu into categories</p>
    </div>
    <?php if ($action === 'list'): ?>
    <a href="<?php echo SITE_URL; ?>/admin/categories.php?action=add" class="btn btn-primary">
        <i class="fas fa-plus-circle"></i> Add New Category
    </a>
    <?php endif; ?>
</div>

<?php displayAlert(); ?>

<?php if ($action === 'add' || $action === 'edit'): ?>
<!-- Add/Edit Form -->
<div class="dashboard-card">
    <h4>
        <i class="fas <?php echo $action === 'add' ? 'fa-plus' : 'fa-edit'; ?>"></i>
        <?php echo $action === 'add' ? 'Add New Category' : 'Edit Category'; ?>
    </h4>
    
    <form method="POST" class="mt-4">
        <input type="hidden" name="action_type" value="<?php echo $action; ?>">
        <?php if ($action === 'edit'): ?>
        <input type="hidden" name="category_id" value="<?php echo $edit_category['id']; ?>">
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-8">
                <div class="mb-3">
                    <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" required
                           value="<?php echo $edit_category ? htmlspecialchars($edit_category['name']) : ''; ?>"
                           placeholder="e.g., Main Dishes, Appetizers, Desserts">
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"
                              placeholder="Brief description of this category"><?php echo $edit_category ? htmlspecialchars($edit_category['description']) : ''; ?></textarea>
                    <small class="text-muted">This will be displayed to customers browsing the menu</small>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="display_order" class="form-label">Display Order <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="display_order" name="display_order" min="0" required
                           value="<?php echo $edit_category ? $edit_category['display_order'] : 0; ?>">
                    <small class="text-muted">Lower numbers appear first</small>
                </div>
                
                <div class="mb-3">
                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="active" <?php echo (!$edit_category || $edit_category['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($edit_category && $edit_category['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                    <small class="text-muted">Inactive categories won't be visible to customers</small>
                </div>
            </div>
        </div>
        
        <hr>
        
        <div class="d-flex justify-content-between">
            <a href="<?php echo SITE_URL; ?>/admin/categories.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Add Category' : 'Update Category'; ?>
            </button>
        </div>
    </form>
</div>

<?php else: ?>
<!-- Categories List -->
<div class="dashboard-card">
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <div>
            <span class="badge bg-primary"><?php echo count($categories); ?> categories</span>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="toggleReorderMode">
            <i class="fas fa-sort"></i> Reorder Categories
        </button>
    </div>
    
    <?php if (empty($categories)): ?>
    <div class="text-center py-5">
        <i class="fas fa-th-large fa-3x text-muted mb-3"></i>
        <p class="text-muted">No categories yet</p>
        <a href="<?php echo SITE_URL; ?>/admin/categories.php?action=add" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Your First Category
        </a>
    </div>
    <?php else: ?>
    
    <!-- Normal View -->
    <div id="normalView">
        <div class="table-responsive">
            <table class="table table-hover" id="categoriesTable">
                <thead>
                    <tr>
                        <th style="width: 80px;">Order</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Items</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?php echo $category['display_order']; ?></span></td>
                        <td><strong><?php echo htmlspecialchars($category['name']); ?></strong></td>
                        <td>
                            <?php if ($category['description']): ?>
                                <small class="text-muted"><?php echo htmlspecialchars(substr($category['description'], 0, 60)); ?><?php echo strlen($category['description']) > 60 ? '...' : ''; ?></small>
                            <?php else: ?>
                                <small class="text-muted fst-italic">No description</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($category['item_count'] > 0): ?>
                                <span class="badge bg-info"><?php echo $category['item_count']; ?> items</span>
                            <?php else: ?>
                                <span class="text-muted">0 items</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action_type" value="toggle_status">
                                <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                                <input type="hidden" name="new_status" value="<?php echo $category['status'] === 'active' ? 'inactive' : 'active'; ?>">
                                <button type="submit" class="btn btn-sm <?php echo $category['status'] === 'active' ? 'btn-success' : 'btn-secondary'; ?>">
                                    <?php echo ucfirst($category['status']); ?>
                                </button>
                            </form>
                        </td>
                        <td><?php echo formatDate($category['created_at']); ?></td>
                        <td>
                            <a href="<?php echo SITE_URL; ?>/admin/categories.php?action=edit&id=<?php echo $category['id']; ?>" 
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger" title="Delete"
                                    onclick="confirmDelete(<?php echo $category['id']; ?>, '<?php echo htmlspecialchars(addslashes($category['name'])); ?>', <?php echo $category['item_count']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Reorder View -->
    <div id="reorderView" style="display: none;">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Drag and drop categories to reorder them. Click "Save Order" when done.
        </div>
        <ul id="sortableCategories" class="list-group">
            <?php foreach ($categories as $category): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center" data-id="<?php echo $category['id']; ?>" style="cursor: move;">
                <div>
                    <i class="fas fa-grip-vertical text-muted me-2"></i>
                    <strong><?php echo htmlspecialchars($category['name']); ?></strong>
                    <span class="badge bg-secondary ms-2"><?php echo $category['display_order']; ?></span>
                </div>
                <span class="badge bg-info"><?php echo $category['item_count']; ?> items</span>
            </li>
            <?php endforeach; ?>
        </ul>
        <div class="mt-3">
            <button type="button" class="btn btn-primary" id="saveOrder">
                <i class="fas fa-save"></i> Save Order
            </button>
            <button type="button" class="btn btn-secondary" id="cancelReorder">
                <i class="fas fa-times"></i> Cancel
            </button>
        </div>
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
                <p>Are you sure you want to delete <strong id="deleteCategoryName"></strong>?</p>
                <div id="itemWarning" style="display: none;">
                    <p class="text-danger"><i class="fas fa-exclamation-circle"></i> <strong>Warning:</strong> This category has <span id="itemCount"></span> menu item(s). You must move or delete them first.</p>
                </div>
                <p class="text-danger small" id="deleteNote">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <form method="POST" id="deleteForm">
                    <input type="hidden" name="action_type" value="delete">
                    <input type="hidden" name="category_id" id="deleteCategoryId">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="deleteButton">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
function confirmDelete(categoryId, categoryName, itemCount) {
    document.getElementById('deleteCategoryId').value = categoryId;
    document.getElementById('deleteCategoryName').textContent = categoryName;
    
    if (itemCount > 0) {
        document.getElementById('itemWarning').style.display = 'block';
        document.getElementById('itemCount').textContent = itemCount;
        document.getElementById('deleteButton').disabled = true;
        document.getElementById('deleteNote').style.display = 'none';
    } else {
        document.getElementById('itemWarning').style.display = 'none';
        document.getElementById('deleteButton').disabled = false;
        document.getElementById('deleteNote').style.display = 'block';
    }
    
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// Initialize DataTable
$(document).ready(function() {
    if ($.fn.DataTable) {
        $('#categoriesTable').DataTable({
            pageLength: 25,
            order: [[0, 'asc']],
            columnDefs: [
                { orderable: false, targets: [6] }
            ]
        });
    }
});

// Reorder functionality
let sortable;
const toggleReorderBtn = document.getElementById('toggleReorderMode');
const normalView = document.getElementById('normalView');
const reorderView = document.getElementById('reorderView');
const saveOrderBtn = document.getElementById('saveOrder');
const cancelReorderBtn = document.getElementById('cancelReorder');

if (toggleReorderBtn) {
    toggleReorderBtn.addEventListener('click', function() {
        normalView.style.display = 'none';
        reorderView.style.display = 'block';
        
        // Initialize Sortable
        const el = document.getElementById('sortableCategories');
        sortable = Sortable.create(el, {
            animation: 150,
            ghostClass: 'bg-light'
        });
    });
}

if (cancelReorderBtn) {
    cancelReorderBtn.addEventListener('click', function() {
        normalView.style.display = 'block';
        reorderView.style.display = 'none';
        if (sortable) {
            sortable.destroy();
        }
    });
}

if (saveOrderBtn) {
    saveOrderBtn.addEventListener('click', function() {
        const items = document.querySelectorAll('#sortableCategories li');
        const orderData = [];
        
        items.forEach((item, index) => {
            orderData.push({
                id: item.dataset.id,
                order: index + 1
            });
        });
        
        // Send AJAX request
        fetch('<?php echo SITE_URL; ?>/admin/categories.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action_type=reorder&order_data=' + encodeURIComponent(JSON.stringify(orderData))
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: 'Category order updated successfully',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update order: ' + data.message
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to update order'
            });
        });
    });
}
</script>

<style>
#sortableCategories li {
    transition: background-color 0.2s;
}
#sortableCategories li:hover {
    background-color: #f8f9fa;
}
.sortable-ghost {
    opacity: 0.4;
    background: #f8f9fa;
}
</style>

<?php endif; ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
