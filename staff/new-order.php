<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireStaff();

$page_title = 'New Order';

// Use a separate staff cart session key so it doesn't conflict
if (!isset($_SESSION['staff_cart'])) {
    $_SESSION['staff_cart'] = [];
}

// Handle place order submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $customer_name = sanitize($_POST['customer_name'] ?? '');
    $order_type = sanitize($_POST['order_type'] ?? 'dine-in');
    $special_instructions = sanitize($_POST['special_instructions'] ?? '');
    $discount_type = sanitize($_POST['discount_type'] ?? 'none');

    // Validate discount type
    if (!in_array($discount_type, ['none', 'pwd', 'senior_citizen'])) {
        $discount_type = 'none';
    }

    if (empty($customer_name)) $customer_name = 'Walk-in Customer';

    if (empty($_SESSION['staff_cart'])) {
        $error = 'Cart is empty. Please add items before placing an order.';
    } else {
        try {
            $pdo->beginTransaction();

            // Check stock availability
            foreach ($_SESSION['staff_cart'] as $item_id => $item) {
                $stmt = $pdo->prepare("SELECT stock_quantity, name, category_id FROM menu_items WHERE id = ?");
                $stmt->execute([$item_id]);
                $menu_item = $stmt->fetch();

                if ($menu_item && $menu_item['stock_quantity'] !== null) {
                    if ($menu_item['stock_quantity'] < $item['quantity']) {
                        throw new Exception("Insufficient stock for " . $menu_item['name']);
                    }
                }

                // Special case: check inventory for Chicken (whole) in ingredients table
                if ($item_id == 1) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 1");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        $required_qty = $item['quantity'] * 1.5;
                        if ($ingredient['quantity'] < $required_qty) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for Pigar Pigar (Sharing) in ingredients table
                if ($item_id == 9) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 82");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        if ($ingredient['quantity'] < $item['quantity']) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for Eggs (id=37) if category_id == 4
                if ($menu_item && isset($menu_item['category_id']) && $menu_item['category_id'] == 4) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 37");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        if ($ingredient['quantity'] < $item['quantity']) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for Chicken Wings (id=2) if category_id == 7
                if ($menu_item && isset($menu_item['category_id']) && $menu_item['category_id'] == 7) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 2");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        if ($ingredient['quantity'] < $item['quantity']) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for Coke 1.5 liters in ingredients table
                if ($item_id == 63) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 67");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        $required_qty = $item['quantity'] * 1.5;
                        if ($ingredient['quantity'] < $required_qty) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for Sprite 1.5 liter in ingredients table
                if ($item_id == 64) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 83");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        $required_qty = $item['quantity'] * 1.5;
                        if ($ingredient['quantity'] < $required_qty) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for SIZZLING BURGER PATTIES in ingredients table
                if ($item_id == 16) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 13");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        if ($ingredient['quantity'] < $item['quantity']) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for CORNSILOG in ingredients table
                if ($item_id == 30) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 15");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        $required_qty = $item['quantity'] * 0.5;
                        if ($ingredient['quantity'] < $required_qty) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for HOTTSILOG in ingredients table
                if ($item_id == 29) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 12");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        if ($ingredient['quantity'] < $item['quantity']) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for TOCILOG in ingredients table
                if ($item_id == 28) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 14");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        $required_qty = $item['quantity'] * 0.5;
                        if ($ingredient['quantity'] < $required_qty) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for SIOMSILOG in ingredients table
                if ($item_id == 77) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 70");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        $required_qty = $item['quantity'] * 3;
                        if ($ingredient['quantity'] < $required_qty) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for BANGSILOG in ingredients table
                if ($item_id == 26) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 17");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        if ($ingredient['quantity'] < $item['quantity']) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }

                // Special case: check inventory for SIZZLING CHICKEN INASAL / KOKOK INASAL in ingredients table
                if ($item_id == 20 || $item_id == 42) {
                    $stmt_ing = $pdo->prepare("SELECT quantity, name FROM ingredients WHERE id = 84");
                    $stmt_ing->execute();
                    $ingredient = $stmt_ing->fetch();
                    if ($ingredient && $ingredient['quantity'] !== null) {
                        if ($ingredient['quantity'] < $item['quantity']) {
                            throw new Exception("Insufficient ingredient stock for " . $ingredient['name']);
                        }
                    }
                }
            }

            // Generate order number
            $order_number = generateOrderNumber();

            // Calculate subtotal
            $subtotal = 0;
            foreach ($_SESSION['staff_cart'] as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            // Apply 20% discount for PWD or Senior Citizen
            $discount_amount = 0;
            if ($discount_type === 'pwd' || $discount_type === 'senior_citizen') {
                $discount_amount = round($subtotal * 0.20, 2);
            }
            $total_amount = $subtotal - $discount_amount;

            // Insert order
            $stmt = $pdo->prepare("
                INSERT INTO orders (
                    order_number, order_type, customer_name,
                    customer_phone, customer_email, customer_address,
                    total_amount, status, special_instructions,
                    discount_type, discount_amount
                ) VALUES (?, ?, ?, NULL, NULL, NULL, ?, 'pending', ?, ?, ?)
            ");
            $stmt->execute([
                $order_number,
                $order_type,
                $customer_name,
                $total_amount,
                $special_instructions,
                $discount_type,
                $discount_amount
            ]);

            $order_id = $pdo->lastInsertId();

            // Insert order items
            $stmt = $pdo->prepare("
                INSERT INTO order_items (
                    order_id, menu_item_id, item_name, quantity, price, subtotal
                ) VALUES (?, ?, ?, ?, ?, ?)
            ");

            foreach ($_SESSION['staff_cart'] as $item_id => $item) {
                $subtotal = $item['price'] * $item['quantity'];
                $stmt->execute([
                    $order_id,
                    $item_id,
                    $item['name'],
                    $item['quantity'],
                    $item['price'],
                    $subtotal
                ]);

                // Decrease stock
                $stmt_check = $pdo->prepare("SELECT stock_quantity, category_id FROM menu_items WHERE id = ?");
                $stmt_check->execute([$item_id]);
                $item_data = $stmt_check->fetch();
                $current_stock = $item_data !== false ? $item_data['stock_quantity'] : false;
                $category_id = $item_data !== false ? $item_data['category_id'] : null;

                if ($current_stock !== null && $current_stock !== false) {
                    $new_stock = $current_stock - $item['quantity'];
                    if ($new_stock <= 0) {
                        $stmt_update = $pdo->prepare("UPDATE menu_items SET stock_quantity = 0, is_available = 0 WHERE id = ?");
                        $stmt_update->execute([$item_id]);
                    } else {
                        $stmt_update = $pdo->prepare("UPDATE menu_items SET stock_quantity = ? WHERE id = ?");
                        $stmt_update->execute([$new_stock, $item_id]);
                    }
                }

                // Special case: deduct inventory for Chicken (whole) from ingredients table
                if ($item_id == 1) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 1");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $deduct_qty = $item['quantity'] * 1.5;
                        $new_ing_stock = $current_ing_stock - $deduct_qty;
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 1");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 1");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for Pigar Pigar (Sharing) from ingredients table
                if ($item_id == 9) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 82");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $new_ing_stock = $current_ing_stock - $item['quantity'];
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 82");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 82");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for Eggs (id=37) if category_id == 4
                if (isset($category_id) && $category_id == 4) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 37");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $new_ing_stock = $current_ing_stock - $item['quantity'];
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 37");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 37");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for Chicken Wings (id=2) if category_id == 7
                if (isset($category_id) && $category_id == 7) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 2");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $deduct_qty = $item['quantity'] * 0.25;
                        $new_ing_stock = $current_ing_stock - $deduct_qty;
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 2");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 2");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for CHICKEN WINGS - CW3 (4PCS) from ingredients table
                if ($item_id == 41) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 2");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $deduct_qty = $item['quantity'] * 0.25;
                        $new_ing_stock = $current_ing_stock - $deduct_qty;
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 2");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 2");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for Coke 1.5 liters from ingredients table
                if ($item_id == 63) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 67");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $deduct_qty = $item['quantity'] * 1.5;
                        $new_ing_stock = $current_ing_stock - $deduct_qty;
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 67");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 67");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for Sprite 1.5 liter from ingredients table
                if ($item_id == 64) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 83");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $deduct_qty = $item['quantity'] * 1.5;
                        $new_ing_stock = $current_ing_stock - $deduct_qty;
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 83");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 83");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for SIZZLING BURGER PATTIES from ingredients table
                if ($item_id == 16) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 13");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $new_ing_stock = $current_ing_stock - $item['quantity'];
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 13");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 13");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for CORNSILOG from ingredients table
                if ($item_id == 30) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 15");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $deduct_qty = $item['quantity'] * 0.5;
                        $new_ing_stock = $current_ing_stock - $deduct_qty;
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 15");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 15");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for HOTTSILOG from ingredients table
                if ($item_id == 29) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 12");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $new_ing_stock = $current_ing_stock - $item['quantity'];
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 12");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 12");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for TOCILOG from ingredients table
                if ($item_id == 28) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 14");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $deduct_qty = $item['quantity'] * 0.5;
                        $new_ing_stock = $current_ing_stock - $deduct_qty;
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 14");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 14");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for SIOMSILOG from ingredients table
                if ($item_id == 77) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 70");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $deduct_qty = $item['quantity'] * 3;
                        $new_ing_stock = $current_ing_stock - $deduct_qty;
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 70");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 70");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for BANGSILOG from ingredients table
                if ($item_id == 26) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 17");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $new_ing_stock = $current_ing_stock - $item['quantity'];
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 17");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 17");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }

                // Special case: deduct inventory for SIZZLING CHICKEN INASAL / KOKOK INASAL from ingredients table
                if ($item_id == 20 || $item_id == 42) {
                    $stmt_ing_check = $pdo->prepare("SELECT quantity FROM ingredients WHERE id = 84");
                    $stmt_ing_check->execute();
                    $current_ing_stock = $stmt_ing_check->fetchColumn();

                    if ($current_ing_stock !== null && $current_ing_stock !== false) {
                        $new_ing_stock = $current_ing_stock - $item['quantity'];
                        if ($new_ing_stock <= 0) {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = 0 WHERE id = 84");
                            $stmt_ing_update->execute();
                        } else {
                            $stmt_ing_update = $pdo->prepare("UPDATE ingredients SET quantity = ? WHERE id = 84");
                            $stmt_ing_update->execute([$new_ing_stock]);
                        }
                    }
                }
            }

            $pdo->commit();

            // Clear staff cart
            $_SESSION['staff_cart'] = [];

            // Redirect to order details
            header("Location: " . SITE_URL . "/staff/order-details.php?id=" . $order_id . "&new=1");
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}

// Fetch categories
$stmt = $pdo->query("SELECT * FROM categories WHERE status = 'active' ORDER BY display_order");
$categories = $stmt->fetchAll();

// Fetch menu items
$selected_category = isset($_GET['category']) ? (int)$_GET['category'] : 0;

if ($selected_category > 0) {
    $stmt = $pdo->prepare("
        SELECT m.*, c.name as category_name
        FROM menu_items m
        JOIN categories c ON m.category_id = c.id
        WHERE m.category_id = ? AND m.is_available = 1
        ORDER BY m.name
    ");
    $stmt->execute([$selected_category]);
} else {
    $stmt = $pdo->query("
        SELECT m.*, c.name as category_name
        FROM menu_items m
        JOIN categories c ON m.category_id = c.id
        WHERE m.is_available = 1
        ORDER BY c.display_order, m.name
    ");
}
$menu_items = $stmt->fetchAll();

// Calculate cart totals
$cart_total = 0;
$cart_count = 0;
foreach ($_SESSION['staff_cart'] as $item) {
    $cart_total += $item['price'] * $item['quantity'];
    $cart_count += $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Staff Portal - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/staff.css?v=<?php echo time(); ?>">
    <style>
        body {
            padding-top: 56px;
            background: #f0f2f5;
        }

        .pos-wrapper {
            display: flex;
            height: calc(100vh - 56px);
            overflow: hidden;
        }

        /* Left: Category + Menu */
        .pos-menu-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Category tabs */
        .pos-categories {
            background: #fff;
            padding: 10px 15px;
            border-bottom: 2px solid #e0e0e0;
            display: flex;
            gap: 8px;
            overflow-x: auto;
            flex-shrink: 0;
        }

        .pos-categories::-webkit-scrollbar {
            height: 4px;
        }

        .pos-categories::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 4px;
        }

        .pos-cat-btn {
            padding: 8px 18px;
            border: 2px solid #dee2e6;
            border-radius: 25px;
            background: #fff;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.85rem;
            white-space: nowrap;
            transition: all 0.2s;
            color: #555;
            text-decoration: none;
        }

        .pos-cat-btn:hover {
            border-color: #007bff;
            color: #007bff;
            background: #f0f7ff;
        }

        .pos-cat-btn.active {
            background: #007bff;
            color: #fff;
            border-color: #007bff;
        }

        /* Menu items grid */
        .pos-items-container {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
        }

        .pos-category-section {
            margin-bottom: 20px;
        }

        .pos-category-heading {
            font-weight: 700;
            font-size: 1rem;
            color: #333;
            padding: 8px 12px;
            background: #e9ecef;
            border-radius: 8px;
            margin-bottom: 12px;
            border-left: 4px solid #007bff;
        }

        .pos-items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 12px;
            align-content: start;
        }

        .pos-item-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08);
            border: 2px solid transparent;
        }

        .pos-item-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-color: #007bff;
            transform: translateY(-2px);
        }

        .pos-item-card img {
            width: 100%;
            height: 110px;
            object-fit: cover;
        }

        .pos-item-info {
            padding: 10px;
        }

        .pos-item-name {
            font-weight: 700;
            font-size: 0.82rem;
            color: #333;
            margin-bottom: 4px;
            line-height: 1.2;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .pos-item-cat {
            font-size: 0.7rem;
            color: #888;
            margin-bottom: 4px;
        }

        .pos-item-price {
            font-weight: 700;
            color: #dc3545;
            font-size: 0.95rem;
        }

        /* Right: Cart sidebar */
        .pos-cart-section {
            width: 380px;
            min-width: 380px;
            background: #fff;
            border-left: 2px solid #e0e0e0;
            display: flex;
            flex-direction: column;
        }

        .pos-cart-header {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: #fff;
            padding: 15px 20px;
            font-weight: 700;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .pos-cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 10px 15px;
        }

        .pos-cart-empty {
            text-align: center;
            padding: 40px 20px;
            color: #aaa;
        }

        .pos-cart-empty i {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .pos-cart-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #f0f0f0;
            gap: 10px;
        }

        .pos-cart-item-info {
            flex: 1;
        }

        .pos-cart-item-name {
            font-weight: 700;
            font-size: 0.85rem;
            color: #333;
        }

        .pos-cart-item-price {
            font-size: 0.8rem;
            color: #888;
        }

        .pos-cart-item-subtotal {
            font-weight: 700;
            color: #dc3545;
            font-size: 0.85rem;
        }

        .pos-cart-qty {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .pos-cart-qty button {
            width: 28px;
            height: 28px;
            border: 1px solid #ddd;
            border-radius: 50%;
            background: #f8f9fa;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            transition: all 0.2s;
        }

        .pos-cart-qty button:hover {
            background: #007bff;
            color: #fff;
            border-color: #007bff;
        }

        .pos-cart-qty span {
            min-width: 24px;
            text-align: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .pos-cart-remove {
            color: #dc3545;
            cursor: pointer;
            font-size: 0.85rem;
            padding: 4px;
        }

        .pos-cart-remove:hover {
            color: #a71d2a;
        }

        /* Cart footer: customer info + totals + place order */
        .pos-cart-footer {
            border-top: 2px solid #e0e0e0;
            padding: 15px;
            background: #f8f9fa;
            flex-shrink: 0;
        }

        .pos-cart-total {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            font-size: 1.3rem;
            color: #dc3545;
            margin-bottom: 12px;
            padding: 8px 0;
            border-bottom: 2px dashed #ddd;
        }

        .pos-customer-fields label {
            font-weight: 600;
            font-size: 0.8rem;
            color: #555;
            margin-bottom: 2px;
        }

        .pos-customer-fields .form-control,
        .pos-customer-fields .form-select {
            font-size: 0.85rem;
            padding: 6px 10px;
        }

        .pos-place-order-btn {
            width: 100%;
            padding: 12px;
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Search bar */
        .pos-search {
            padding: 10px 15px;
            background: #fff;
            border-bottom: 1px solid #e0e0e0;
            flex-shrink: 0;
        }

        .pos-search input {
            border-radius: 25px;
            padding: 8px 18px;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .pos-wrapper {
                flex-direction: column;
                height: auto;
            }

            .pos-cart-section {
                width: 100%;
                min-width: 100%;
                max-height: 60vh;
            }

            .pos-menu-section {
                min-height: 50vh;
            }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top" id="staffNavbar">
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
                        <a class="nav-link" href="<?php echo SITE_URL; ?>/staff/">
                            <i class="fas fa-list"></i> Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo SITE_URL; ?>/staff/new-order.php">
                            <i class="fas fa-plus-circle"></i> New Order
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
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

    <div class="pos-wrapper">
        <!-- LEFT: Menu Section -->
        <div class="pos-menu-section">
            <!-- Search -->
            <div class="pos-search">
                <input type="text" id="menuSearch" class="form-control" placeholder="🔍 Search menu items...">
            </div>

            <!-- Category Tabs -->
            <div class="pos-categories">
                <a href="<?php echo SITE_URL; ?>/staff/new-order.php" class="pos-cat-btn <?php echo $selected_category == 0 ? 'active' : ''; ?>">
                    All Items
                </a>
                <?php foreach ($categories as $cat): ?>
                <a href="<?php echo SITE_URL; ?>/staff/new-order.php?category=<?php echo $cat['id']; ?>" class="pos-cat-btn <?php echo $selected_category == $cat['id'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($cat['name']); ?>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Menu Items Grid -->
            <div class="pos-items-container" id="menuItemsContainer">
                <?php if (empty($menu_items)): ?>
                    <div class="text-center py-5 w-100" style="grid-column: 1 / -1;">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No items found in this category.</p>
                    </div>
                <?php else: ?>
                    <?php
                    $current_category = '';
                    foreach ($menu_items as $item):
                        if ($item['category_name'] !== $current_category):
                            if ($current_category !== ''):
                                echo '</div></div>';
                            endif;
                            $current_category = $item['category_name'];
                            echo '<div class="pos-category-section">';
                            echo '<div class="pos-category-heading">' . htmlspecialchars($current_category) . '</div>';
                            echo '<div class="pos-items-grid">';
                        endif;
                    ?>
                    <div class="pos-item-card" onclick="addToCart(<?php echo $item['id']; ?>, '<?php echo addslashes(htmlspecialchars($item['name'])); ?>', <?php echo $item['price']; ?>, '<?php echo addslashes($item['image'] ?? ''); ?>', '<?php echo addslashes(htmlspecialchars($item['category_name'])); ?>')" data-name="<?php echo htmlspecialchars(strtolower($item['name'])); ?>" data-category="<?php echo htmlspecialchars(strtolower($item['category_name'])); ?>">
                        <img src="<?php echo $item['image'] ? UPLOAD_URL . rawurlencode($item['image']) : SITE_URL . '/assets/images/default_menu_image.jpg'; ?>"
                             alt="<?php echo htmlspecialchars($item['name']); ?>"
                             loading="lazy">
                        <div class="pos-item-info">
                            <div class="pos-item-cat"><?php echo htmlspecialchars($item['category_name']); ?></div>
                            <div class="pos-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="pos-item-price"><?php echo formatPrice($item['price']); ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    </div></div>
                <?php endif; ?>
            </div>
        </div>

        <!-- RIGHT: Cart Section -->
        <div class="pos-cart-section">
            <div class="pos-cart-header">
                <i class="fas fa-shopping-cart"></i> Current Order
                <span class="badge bg-light text-primary ms-2" id="cartCountBadge"><?php echo $cart_count; ?></span>
            </div>

            <div class="pos-cart-items" id="cartItemsContainer">
                <?php if (empty($_SESSION['staff_cart'])): ?>
                    <div class="pos-cart-empty" id="cartEmpty">
                        <i class="fas fa-shopping-basket"></i>
                        <p>No items in the order yet.</p>
                        <small>Click menu items to add them here.</small>
                    </div>
                <?php else: ?>
                    <?php foreach ($_SESSION['staff_cart'] as $item_id => $item): ?>
                    <div class="pos-cart-item" id="cart-item-<?php echo $item_id; ?>">
                        <div class="pos-cart-item-info">
                            <div class="pos-cart-item-name"><?php echo htmlspecialchars($item['name']); ?></div>
                            <div class="pos-cart-item-price">₱<?php echo number_format($item['price'], 2); ?> each</div>
                        </div>
                        <div class="pos-cart-qty">
                            <button type="button" onclick="updateCartQty(<?php echo $item_id; ?>, -1)"><i class="fas fa-minus"></i></button>
                            <span id="qty-<?php echo $item_id; ?>"><?php echo $item['quantity']; ?></span>
                            <button type="button" onclick="updateCartQty(<?php echo $item_id; ?>, 1)"><i class="fas fa-plus"></i></button>
                        </div>
                        <div class="pos-cart-item-subtotal" id="subtotal-<?php echo $item_id; ?>">
                            ₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </div>
                        <div class="pos-cart-remove" onclick="removeCartItem(<?php echo $item_id; ?>)">
                            <i class="fas fa-trash"></i>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Cart Footer -->
            <div class="pos-cart-footer">
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger py-2 mb-2" style="font-size:0.85rem;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <div class="pos-cart-total">
                    <span>SUBTOTAL:</span>
                    <span id="cartSubtotal">₱<?php echo number_format($cart_total, 2); ?></span>
                </div>
                <div id="discountRow" class="d-flex justify-content-between mb-1" style="font-size:0.9rem; color:#28a745; display:none !important;">
                    <span><i class="fas fa-tags"></i> Discount (20%):</span>
                    <span id="discountAmount">-₱0.00</span>
                </div>
                <div class="pos-cart-total" style="border-top: 2px solid #dc3545; border-bottom: none; margin-top: 4px;">
                    <span>TOTAL:</span>
                    <span id="cartTotal">₱<?php echo number_format($cart_total, 2); ?></span>
                </div>

                <form method="POST" id="placeOrderForm">
                    <input type="hidden" name="place_order" value="1">
                    <div class="pos-customer-fields">
                        <div class="mb-2">
                            <label><i class="fas fa-user"></i> Customer Name</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="Walk-in Customer" value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>">
                        </div>
                        <div class="mb-2">
                            <label><i class="fas fa-utensils"></i> Order Type</label>
                            <select name="order_type" class="form-select">
                                <option value="dine-in" <?php echo (isset($_POST['order_type']) && $_POST['order_type'] === 'dine-in') ? 'selected' : ''; ?>>Dine In</option>
                                <option value="takeout" <?php echo (isset($_POST['order_type']) && $_POST['order_type'] === 'takeout') ? 'selected' : ''; ?>>Take Out</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label><i class="fas fa-tags"></i> Discount Type</label>
                            <select name="discount_type" class="form-select">
                                <option value="none" <?php echo (isset($_POST['discount_type']) && $_POST['discount_type'] === 'none') ? 'selected' : ''; ?>>None</option>
                                <option value="pwd" <?php echo (isset($_POST['discount_type']) && $_POST['discount_type'] === 'pwd') ? 'selected' : ''; ?>>PWD</option>
                                <option value="senior_citizen" <?php echo (isset($_POST['discount_type']) && $_POST['discount_type'] === 'senior_citizen') ? 'selected' : ''; ?>>Senior Citizen</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label><i class="fas fa-sticky-note"></i> Special Instructions</label>
                            <textarea name="special_instructions" class="form-control" rows="2" placeholder="Optional notes..."><?php echo isset($_POST['special_instructions']) ? htmlspecialchars($_POST['special_instructions']) : ''; ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success pos-place-order-btn" id="placeOrderBtn" <?php echo empty($_SESSION['staff_cart']) ? 'disabled' : ''; ?>>
                        <i class="fas fa-check-circle"></i> Place Order
                    </button>

                    <button type="button" class="btn btn-outline-danger w-100 mt-2" onclick="clearCart()" <?php echo empty($_SESSION['staff_cart']) ? 'disabled' : ''; ?> id="clearCartBtn">
                        <i class="fas fa-trash-alt"></i> Clear Cart
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    const SITE_URL = '<?php echo SITE_URL; ?>';

    // Local cart mirror for fast UI updates
    let cart = <?php echo json_encode($_SESSION['staff_cart'] ?: new stdClass()); ?>;

    // Search filter
    document.getElementById('menuSearch').addEventListener('input', function() {
        const query = this.value.toLowerCase();
        document.querySelectorAll('.pos-item-card').forEach(function(card) {
            const name = card.getAttribute('data-name') || '';
            const category = card.getAttribute('data-category') || '';
            if (name.includes(query) || category.includes(query)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });

        // Hide category sections that have no visible items
        document.querySelectorAll('.pos-category-section').forEach(function(section) {
            const visibleItems = section.querySelectorAll('.pos-item-card:not([style*="display: none"])');
            section.style.display = visibleItems.length > 0 ? '' : 'none';
        });
    });

    function addToCart(id, name, price, image, category) {
        $.ajax({
            url: SITE_URL + '/staff/api/staff-cart.php',
            method: 'POST',
            data: { action: 'add', item_id: id, quantity: 1 },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    cart = res.cart;
                    renderCart();
                    // Quick visual feedback
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: name + ' added',
                        showConfirmButton: false,
                        timer: 800
                    });
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to add item.', 'error');
            }
        });
    }

    function updateCartQty(id, change) {
        const currentQty = cart[id] ? cart[id].quantity : 0;
        const newQty = currentQty + change;

        if (newQty <= 0) {
            removeCartItem(id);
            return;
        }

        $.ajax({
            url: SITE_URL + '/staff/api/staff-cart.php',
            method: 'POST',
            data: { action: 'update', item_id: id, quantity: newQty },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    cart = res.cart;
                    renderCart();
                }
            }
        });
    }

    function removeCartItem(id) {
        $.ajax({
            url: SITE_URL + '/staff/api/staff-cart.php',
            method: 'POST',
            data: { action: 'remove', item_id: id },
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    cart = res.cart;
                    renderCart();
                }
            }
        });
    }

    function clearCart() {
        Swal.fire({
            title: 'Clear Cart?',
            text: 'Remove all items from the current order?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Yes, clear it!'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: SITE_URL + '/staff/api/staff-cart.php',
                    method: 'POST',
                    data: { action: 'clear' },
                    dataType: 'json',
                    success: function(res) {
                        if (res.success) {
                            cart = {};
                            renderCart();
                        }
                    }
                });
            }
        });
    }

    function renderCart() {
        const container = document.getElementById('cartItemsContainer');
        const keys = Object.keys(cart);

        if (keys.length === 0) {
            container.innerHTML = '<div class="pos-cart-empty" id="cartEmpty">' +
                '<i class="fas fa-shopping-basket"></i>' +
                '<p>No items in the order yet.</p>' +
                '<small>Click menu items to add them here.</small></div>';
            document.getElementById('cartSubtotal').textContent = '₱0.00';
            document.getElementById('cartTotal').textContent = '₱0.00';
            document.getElementById('discountRow').style.display = 'none';
            document.getElementById('discountAmount').textContent = '-₱0.00';
            document.getElementById('cartCountBadge').textContent = '0';
            document.getElementById('placeOrderBtn').disabled = true;
            document.getElementById('clearCartBtn').disabled = true;
            return;
        }

        let html = '';
        let subtotal = 0;
        let count = 0;

        keys.forEach(function(id) {
            const item = cart[id];
            const itemSubtotal = item.price * item.quantity;
            subtotal += itemSubtotal;
            count += item.quantity;

            html += '<div class="pos-cart-item" id="cart-item-' + id + '">' +
                '<div class="pos-cart-item-info">' +
                    '<div class="pos-cart-item-name">' + escapeHtml(item.name) + '</div>' +
                    '<div class="pos-cart-item-price">₱' + parseFloat(item.price).toFixed(2) + ' each</div>' +
                '</div>' +
                '<div class="pos-cart-qty">' +
                    '<button type="button" onclick="updateCartQty(' + id + ', -1)"><i class="fas fa-minus"></i></button>' +
                    '<span id="qty-' + id + '">' + item.quantity + '</span>' +
                    '<button type="button" onclick="updateCartQty(' + id + ', 1)"><i class="fas fa-plus"></i></button>' +
                '</div>' +
                '<div class="pos-cart-item-subtotal" id="subtotal-' + id + '">₱' + itemSubtotal.toFixed(2) + '</div>' +
                '<div class="pos-cart-remove" onclick="removeCartItem(' + id + ')">' +
                    '<i class="fas fa-trash"></i></div>' +
            '</div>';
        });

        container.innerHTML = html;

        // Calculate discount
        var discountType = document.querySelector('select[name="discount_type"]').value;
        var discount = 0;
        if (discountType === 'pwd' || discountType === 'senior_citizen') {
            discount = subtotal * 0.20;
        }
        var total = subtotal - discount;

        document.getElementById('cartSubtotal').textContent = '₱' + subtotal.toFixed(2);
        if (discount > 0) {
            document.getElementById('discountRow').style.display = 'flex';
            document.getElementById('discountRow').style.cssText = 'font-size:0.9rem; color:#28a745; display:flex !important;';
            document.getElementById('discountAmount').textContent = '-₱' + discount.toFixed(2);
        } else {
            document.getElementById('discountRow').style.display = 'none';
            document.getElementById('discountRow').style.cssText = 'font-size:0.9rem; color:#28a745; display:none !important;';
            document.getElementById('discountAmount').textContent = '-₱0.00';
        }
        document.getElementById('cartTotal').textContent = '₱' + total.toFixed(2);
        document.getElementById('cartCountBadge').textContent = count;
        document.getElementById('placeOrderBtn').disabled = false;
        document.getElementById('clearCartBtn').disabled = false;
    }

    // Recalculate totals when discount type changes
    document.querySelector('select[name="discount_type"]').addEventListener('change', function() {
        renderCart();
    });

    function escapeHtml(text) {
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(text));
        return div.innerHTML;
    }

    // Confirm before placing order
    document.getElementById('placeOrderForm').addEventListener('submit', function(e) {
        e.preventDefault();
        var form = this;

        if (Object.keys(cart).length === 0) {
            Swal.fire('Error', 'Cart is empty!', 'error');
            return;
        }

        var customerName = form.customer_name.value || 'Walk-in Customer';
        var orderType = form.order_type.value;
        var discountType = form.discount_type.value;
        var discountLabel = discountType === 'pwd' ? 'PWD (20% off)' : (discountType === 'senior_citizen' ? 'Senior Citizen (20% off)' : 'None');

        Swal.fire({
            title: 'Place Order?',
            html: '<strong>Customer:</strong> ' + escapeHtml(customerName) + '<br>' +
                  '<strong>Type:</strong> ' + (orderType === 'dine-in' ? 'Dine In' : 'Take Out') + '<br>' +
                  '<strong>Discount:</strong> ' + discountLabel + '<br>' +
                  '<strong>Total:</strong> ' + document.getElementById('cartTotal').textContent,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            confirmButtonText: '<i class="fas fa-check"></i> Yes, place order!'
        }).then(function(result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
    </script>
</body>
</html>
``` 
