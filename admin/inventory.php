<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

$page_title = 'Inventory Management';

// Auto stock-out expired ingredients
$expired_count = autoStockOutExpired($pdo);

// Handle form submissions
$message = '';
$error = '';

if ($expired_count > 0) {
    $message = $expired_count . ' expired ingredient(s) have been automatically stocked out.';
}

// Add new ingredient
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $name = trim($_POST['name']);
        $category = trim($_POST['category']);
        $quantity = floatval($_POST['quantity']);
        $unit = trim($_POST['unit']);
        $min_stock = floatval($_POST['min_stock']);
        $cost_per_unit = floatval($_POST['cost_per_unit']);
        $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
        
        if (empty($name)) {
            $error = 'Ingredient name is required.';
        } else {
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO ingredients (name, category, quantity, unit, min_stock_level, cost_per_unit, expiry_date, created_by)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$name, $category, $quantity, $unit, $min_stock, $cost_per_unit, $expiry_date, $_SESSION['user_id']]);
                
                // Log the initial stock
                $ingredient_id = $pdo->lastInsertId();
                $stmt = $pdo->prepare("
                    INSERT INTO ingredient_logs (ingredient_id, transaction_type, quantity, notes, created_by)
                    VALUES (?, 'stock_in', ?, 'Initial stock entry', ?)
                ");
                $stmt->execute([$ingredient_id, $quantity, $_SESSION['user_id']]);
                
                $message = 'Ingredient added successfully!';
            } catch (PDOException $e) {
                $error = 'Error adding ingredient: ' . $e->getMessage();
            }
        }
    }
    
    // Update stock
    if ($_POST['action'] === 'update_stock') {
        $ingredient_id = intval($_POST['ingredient_id']);
        $transaction_type = $_POST['transaction_type'];
        $quantity = floatval($_POST['quantity']);
        $notes = trim($_POST['notes']);
        
        try {
            $pdo->beginTransaction();
            
            // Get current quantity
            $stmt = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = ?");
            $stmt->execute([$ingredient_id]);
            $current = $stmt->fetchColumn();
            
            // Calculate new quantity
            if ($transaction_type === 'stock_in') {
                $new_quantity = $current + $quantity;
            } elseif ($transaction_type === 'stock_out') {
                $new_quantity = $current - $quantity;
                if ($new_quantity < 0) {
                    throw new Exception('Cannot reduce stock below zero.');
                }
            } else { // adjustment
                $new_quantity = $quantity;
                $quantity = $quantity - $current; // Store the difference
            }
            
            // Update ingredient quantity
            $stmt = $pdo->prepare("UPDATE ingredients SET quantity = ?, updated_by = ? WHERE id = ?");
            $stmt->execute([$new_quantity, $_SESSION['user_id'], $ingredient_id]);
            
            // Log the transaction
            $stmt = $pdo->prepare("
                INSERT INTO ingredient_logs (ingredient_id, transaction_type, quantity, notes, created_by)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$ingredient_id, $transaction_type, $quantity, $notes, $_SESSION['user_id']]);
            
            $pdo->commit();
            $message = 'Stock updated successfully!';
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Error updating stock: ' . $e->getMessage();
        }
    }
    
    // Edit ingredient
    if ($_POST['action'] === 'edit') {
        $id = intval($_POST['id']);
        $name = trim($_POST['name']);
        $category = trim($_POST['category']);
        $unit = trim($_POST['unit']);
        $min_stock = floatval($_POST['min_stock']);
        $cost_per_unit = floatval($_POST['cost_per_unit']);
        $expiry_date = !empty($_POST['expiry_date']) ? $_POST['expiry_date'] : null;
        
        try {
            $stmt = $pdo->prepare("
                UPDATE ingredients 
                SET name = ?, category = ?, unit = ?, min_stock_level = ?, cost_per_unit = ?, expiry_date = ?, updated_by = ?
                WHERE id = ?
            ");
            $stmt->execute([$name, $category, $unit, $min_stock, $cost_per_unit, $expiry_date, $_SESSION['user_id'], $id]);
            $message = 'Ingredient updated successfully!';
        } catch (PDOException $e) {
            $error = 'Error updating ingredient: ' . $e->getMessage();
        }
    }
    
    // Delete ingredient
    if ($_POST['action'] === 'delete') {
        $id = intval($_POST['id']);
        try {
            $stmt = $pdo->prepare("DELETE FROM ingredients WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Ingredient deleted successfully!';
        } catch (PDOException $e) {
            $error = 'Error deleting ingredient: ' . $e->getMessage();
        }
    }
}

// Fetch all ingredients
$stmt = $pdo->query("
    SELECT i.*, 
           CASE WHEN i.quantity <= i.min_stock_level THEN 1 ELSE 0 END as low_stock
    FROM ingredients i
    ORDER BY i.category, i.name
");
$ingredients = $stmt->fetchAll();

// Get categories for filter
$categories = $pdo->query("SELECT DISTINCT category FROM ingredients ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

// Get low stock count
$low_stock_count = $pdo->query("SELECT COUNT(*) FROM ingredients WHERE quantity <= min_stock_level")->fetchColumn();

// Get total inventory value
$total_value = $pdo->query("SELECT COALESCE(SUM(quantity * cost_per_unit), 0) FROM ingredients")->fetchColumn();

include __DIR__ . '/../includes/admin-header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-boxes"></i> Inventory Management</h1>
    <p>Manage your ingredients and stock levels</p>
</div>

<?php if ($message): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Statistics Cards -->
<div class="row dashboard-stats mb-4">
    <div class="col-md-3">
        <div class="stat-card blue">
            <div class="stat-content">
                <h2><?php echo count($ingredients); ?></h2>
                <p>Total Ingredients</p>
            </div>
            <i class="fas fa-list stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card <?php echo $low_stock_count > 0 ? 'orange' : 'green'; ?>">
            <div class="stat-content">
                <h2><?php echo $low_stock_count; ?></h2>
                <p>Low Stock Items</p>
            </div>
            <i class="fas fa-exclamation-triangle stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card green">
            <div class="stat-content">
                <h2><?php echo formatPrice($total_value); ?></h2>
                <p>Total Inventory Value</p>
            </div>
            <i class="fas fa-peso-sign stat-icon"></i>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card red">
            <div class="stat-content">
                <h2><?php echo count($categories); ?></h2>
                <p>Categories</p>
            </div>
            <i class="fas fa-tags stat-icon"></i>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="mb-4">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addIngredientModal">
        <i class="fas fa-plus"></i> Add Ingredient
    </button>
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#stockUpdateModal">
        <i class="fas fa-boxes"></i> Update Stock
    </button>
    <a href="<?php echo SITE_URL; ?>/admin/inventory-logs.php" class="btn btn-outline-secondary">
        <i class="fas fa-history"></i> View Logs
    </a>
</div>

<!-- Low Stock Alert -->
<?php if ($low_stock_count > 0): ?>
<div class="alert alert-warning" id="lowStockAlert" style="cursor:pointer;" title="Click to view low stock items">
    <i class="fas fa-exclamation-triangle"></i>
    <strong>Low Stock Alert!</strong> <?php echo $low_stock_count; ?> ingredient(s) are running low on stock.
</div>
<script>
document.getElementById('lowStockAlert').addEventListener('click', function() {
    document.getElementById('statusFilter').value = 'low';
    document.getElementById('statusFilter').dispatchEvent(new Event('change'));
    document.getElementById('inventoryTable').scrollIntoView({ behavior: 'smooth' });
});
</script>
<?php endif; ?>

<!-- Inventory Table -->
<div class="dashboard-card">
    <h4><i class="fas fa-warehouse"></i> Ingredients Inventory</h4>

    <!-- Search & Filter Bar -->
    <div class="row g-3 mb-3 mt-2">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" id="inventorySearch" class="form-control" placeholder="Search ingredient...">
            </div>
        </div>
        <div class="col-md-3">
            <select id="categoryFilter" class="form-select">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <select id="statusFilter" class="form-select">
                <option value="">All Status</option>
                <option value="low">Low Stock</option>
                <option value="ok">In Stock</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-secondary w-100" id="clearFilters">
                <i class="fas fa-times"></i> Clear
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover" id="inventoryTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Unit</th>
                    <th>Min Stock</th>
                    <th>Cost/Unit</th>
                    <th>Value</th>
                    <th>Expiry Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($ingredients)): ?>
                <tr>
                    <td colspan="10" class="text-center text-muted py-4">
                        No ingredients found. Add your first ingredient!
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($ingredients as $item): ?>
                <tr class="<?php echo $item['low_stock'] ? 'table-warning' : ''; ?>">
                    <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($item['category']); ?></span></td>
                    <td><?php echo number_format($item['quantity'], 2); ?></td>
                    <td><?php echo htmlspecialchars($item['unit']); ?></td>
                    <td><?php echo number_format($item['min_stock_level'], 2); ?></td>
                    <td><?php echo formatPrice($item['cost_per_unit']); ?></td>
                    <td><?php echo formatPrice($item['quantity'] * $item['cost_per_unit']); ?></td>
                    <td>
                        <?php if (!empty($item['expiry_date'])): ?>
                            <?php 
                                $expiry = new DateTime($item['expiry_date']);
                                $today = new DateTime();
                                $is_expired = $today > $expiry;
                                $diff = $today->diff($expiry);
                                $is_near_expiry = !$is_expired && $diff->days <= 30;
                            ?>
                            <span class="badge <?php echo $is_expired ? 'bg-danger' : ($is_near_expiry ? 'bg-warning text-dark' : 'bg-info'); ?>">
                                <?php echo date('M d, Y', strtotime($item['expiry_date'])); ?>
                                <?php if ($is_expired): ?> (Expired)<?php endif; ?>
                            </span>
                        <?php else: ?>
                            <span class="text-muted">N/A</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($item['low_stock']): ?>
                            <span class="badge bg-warning text-dark"><i class="fas fa-exclamation-triangle"></i> Low Stock</span>
                        <?php else: ?>
                            <span class="badge bg-success"><i class="fas fa-check"></i> In Stock</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="action-btns">
                            <button class="btn btn-sm btn-info" onclick="editIngredient(<?php echo htmlspecialchars(json_encode($item)); ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-success" onclick="quickStock(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['name']); ?>')">
                                <i class="fas fa-plus-minus"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteIngredient(<?php echo $item['id']; ?>, '<?php echo htmlspecialchars($item['name']); ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Ingredient Modal -->
<div class="modal fade" id="addIngredientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Add New Ingredient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ingredient Name *</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            <option value="Meat & Poultry">Meat & Poultry</option>
                            <option value="Seafood">Seafood</option>
                            <option value="Vegetables">Vegetables</option>
                            <option value="Rice & Grains">Rice & Grains</option>
                            <option value="Sauces & Condiments">Sauces & Condiments</option>
                            <option value="Dairy & Eggs">Dairy & Eggs</option>
                            <option value="Cooking Oil">Cooking Oil</option>
                            <option value="Spices & Seasonings">Spices & Seasonings</option>
                            <option value="Beverages">Beverages</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Initial Quantity *</label>
                            <input type="number" name="quantity" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Unit *</label>
                            <select name="unit" class="form-select" required>
                                <option value="kg">Kilograms (kg)</option>
                                <option value="g">Grams (g)</option>
                                <option value="L">Liters (L)</option>
                                <option value="mL">Milliliters (mL)</option>
                                <option value="pcs">Pieces (pcs)</option>
                                <option value="pack">Pack</option>
                                <option value="bottle">Bottle</option>
                                <option value="can">Can</option>
                                <option value="box">Box</option>
                                <option value="dozen">Dozen</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Minimum Stock Level</label>
                            <input type="number" name="min_stock" class="form-control" step="0.01" min="0" value="10">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cost per Unit (₱)</label>
                            <input type="number" name="cost_per_unit" class="form-control" step="0.01" min="0" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expiry Date</label>
                        <input type="date" name="expiry_date" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Ingredient</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Ingredient Modal -->
<div class="modal fade" id="editIngredientModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Ingredient</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Ingredient Name *</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category" id="edit_category" class="form-select" required>
                            <option value="Meat & Poultry">Meat & Poultry</option>
                            <option value="Seafood">Seafood</option>
                            <option value="Vegetables">Vegetables</option>
                            <option value="Rice & Grains">Rice & Grains</option>
                            <option value="Sauces & Condiments">Sauces & Condiments</option>
                            <option value="Dairy & Eggs">Dairy & Eggs</option>
                            <option value="Cooking Oil">Cooking Oil</option>
                            <option value="Spices & Seasonings">Spices & Seasonings</option>
                            <option value="Beverages">Beverages</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Unit *</label>
                            <select name="unit" id="edit_unit" class="form-select" required>
                                <option value="kg">Kilograms (kg)</option>
                                <option value="g">Grams (g)</option>
                                <option value="L">Liters (L)</option>
                                <option value="mL">Milliliters (mL)</option>
                                <option value="pcs">Pieces (pcs)</option>
                                <option value="pack">Pack</option>
                                <option value="bottle">Bottle</option>
                                <option value="can">Can</option>
                                <option value="box">Box</option>
                                <option value="dozen">Dozen</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Minimum Stock Level</label>
                            <input type="number" name="min_stock" id="edit_min_stock" class="form-control" step="0.01" min="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cost per Unit (₱)</label>
                        <input type="number" name="cost_per_unit" id="edit_cost" class="form-control" step="0.01" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Expiry Date</label>
                        <input type="date" name="expiry_date" id="edit_expiry_date" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Stock Update Modal -->
<div class="modal fade" id="stockUpdateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-boxes"></i> Update Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="update_stock">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Ingredient *</label>
                        <select name="ingredient_id" id="stock_ingredient" class="form-select" required>
                            <option value="">Choose ingredient...</option>
                            <?php foreach ($ingredients as $item): ?>
                            <option value="<?php echo $item['id']; ?>">
                                <?php echo htmlspecialchars($item['name']); ?> 
                                (Current: <?php echo number_format($item['quantity'], 2); ?> <?php echo $item['unit']; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Transaction Type *</label>
                        <select name="transaction_type" class="form-select" required>
                            <option value="stock_in">Stock In (Add)</option>
                            <option value="stock_out">Stock Out (Remove)</option>
                            <option value="adjustment">Adjustment (Set to)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity *</label>
                        <input type="number" name="quantity" class="form-control" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Reason for stock update..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Update Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-trash"></i> Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" id="delete_id">
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="delete_name"></strong>?</p>
                    <p class="text-danger"><small>This action cannot be undone.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$extra_js = <<<'SCRIPT'
<script>
// Edit Ingredient - populate and open the edit modal
function editIngredient(item) {
    $('#edit_id').val(item.id);
    $('#edit_name').val(item.name);
    $('#edit_category').val(item.category);
    $('#edit_unit').val(item.unit);
    $('#edit_min_stock').val(item.min_stock_level);
    $('#edit_cost').val(item.cost_per_unit);
    $('#edit_expiry_date').val(item.expiry_date || '');
    var modal = new bootstrap.Modal(document.getElementById('editIngredientModal'));
    modal.show();
}

// Quick Stock - pre-select ingredient and open the stock update modal
function quickStock(id, name) {
    $('#stock_ingredient').val(id);
    var modal = new bootstrap.Modal(document.getElementById('stockUpdateModal'));
    modal.show();
}

// Delete Ingredient - populate and open the delete confirmation modal
function deleteIngredient(id, name) {
    $('#delete_id').val(id);
    $('#delete_name').text(name);
    var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

$(document).ready(function() {
    // Initialize DataTable with custom search/filter controls
    var table = $('#inventoryTable').DataTable({
        order: [[1, 'asc'], [0, 'asc']],
        pageLength: 25,
        dom: 'lrtip',
        columnDefs: [
            { orderable: false, searchable: false, targets: -1 }
        ]
    });

    // Search functionality
    $('#inventorySearch').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Category filter - use regex exact match on text content
    $('#categoryFilter').on('change', function() {
        var val = this.value;
        if (val) {
            val = $.fn.dataTable.util.escapeRegex(val);
            table.column(1).search('^' + val + '$', true, false).draw();
        } else {
            table.column(1).search('', false, false).draw();
        }
    });

    // Status filter - use regex exact match on text content
    $('#statusFilter').on('change', function() {
        var val = this.value;
        if (val === 'low') {
            table.column(8).search('Low Stock', true, false).draw();
        } else if (val === 'ok') {
            table.column(8).search('^\\s*In Stock\\s*$', true, false).draw();
        } else {
            table.column(8).search('', false, false).draw();
        }
    });

    // Clear all filters
    $('#clearFilters').on('click', function() {
        $('#inventorySearch').val('');
        $('#categoryFilter').val('');
        $('#statusFilter').val('');
        table.search('');
        table.columns().search('');
        table.draw();
    });
});
</script>
SCRIPT;
?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
