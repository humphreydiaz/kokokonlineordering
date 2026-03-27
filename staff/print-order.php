<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireStaff();

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    die('Invalid order ID');
}

// Fetch order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    die('Order not found');
}

// Fetch order items
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Receipt - <?php echo $order['order_number']; ?></title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
        body {
            font-family: 'Courier New', monospace;
            max-width: 300px;
            margin: 20px auto;
            padding: 20px;
        }
        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .receipt-header h2 {
            margin: 5px 0;
            font-size: 18px;
        }
        .receipt-header p {
            margin: 3px 0;
            font-size: 11px;
        }
        .order-info {
            margin: 10px 0;
            font-size: 12px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 12px;
        }
        .items-table td {
            padding: 5px 0;
        }
        .item-name {
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .total-section {
            border-top: 2px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 13px;
        }
        .total-row.grand {
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            border-top: 2px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
            font-size: 11px;
        }
        .print-btn {
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="print-btn no-print">
        <button onclick="window.print()" style="padding: 10px 30px; font-size: 16px; cursor: pointer;">
            Print Receipt
        </button>
        <button onclick="window.close()" style="padding: 10px 30px; font-size: 16px; cursor: pointer; margin-left: 10px;">
            Close
        </button>
    </div>

    <div class="receipt">
        <div class="receipt-header">
            <h2><?php echo RESTAURANT_NAME; ?></h2>
            <p><?php echo RESTAURANT_ADDRESS; ?></p>
            <p>Phone: <?php echo RESTAURANT_PHONE; ?></p>
        </div>

        <div class="order-info">
            <strong>ORDER #: <?php echo htmlspecialchars($order['order_number']); ?></strong><br>
            Date: <?php echo formatDateTime($order['created_at']); ?><br>
            Status: <?php echo strtoupper($order['status']); ?>
            <?php if (!empty($order['order_type'])): ?>
                <br>Type: <?php echo strtoupper(str_replace('-', ' ', $order['order_type'])); ?>
            <?php endif; ?>
            <?php if (!empty($order['table_number'])): ?>
                <br>Table: <?php echo htmlspecialchars($order['table_number']); ?>
            <?php endif; ?>
        </div>

        <div class="order-info">
            <strong>CUSTOMER INFORMATION:</strong><br>
            Name: <?php echo htmlspecialchars($order['customer_name']); ?>
            <?php if (!empty($order['customer_email'])): ?>
                <br>Email: <?php echo htmlspecialchars($order['customer_email']); ?>
            <?php endif; ?>
        </div>

        <?php if ($order['special_instructions']): ?>
        <div class="order-info">
            <strong>SPECIAL INSTRUCTIONS:</strong><br>
            <?php echo nl2br(htmlspecialchars($order['special_instructions'])); ?>
        </div>
        <?php endif; ?>

        <table class="items-table">
            <thead>
                <tr>
                    <td colspan="3" style="border-bottom: 1px solid #000; padding-bottom: 5px;">
                        <strong>ITEMS ORDERED</strong>
                    </td>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order_items as $item): ?>
                <tr>
                    <td class="item-name" colspan="3">
                        <?php echo htmlspecialchars($item['item_name']); ?>
                    </td>
                </tr>
                <tr>
                    <td><?php echo $item['quantity']; ?> x</td>
                    <td class="text-right"><?php echo formatPrice($item['price']); ?></td>
                    <td class="text-right"><?php echo formatPrice($item['subtotal']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-section">
            <?php
                $original_amount = $order['total_amount'] + ($order['discount_amount'] ?? 0);
                $vatable_amount = $original_amount / 1.12;
                $vat_amount     = $original_amount - $vatable_amount;
            ?>
            <div class="total-row">
                <span>NON-VAT AMOUNT:</span>
                <span><?php echo formatPrice($vatable_amount); ?></span>
            </div>
            <div class="total-row">
                <span>VAT (12%):</span>
                <span><?php echo formatPrice($vat_amount); ?></span>
            </div>
            <div class="total-row">
                <span>SUBTOTAL:</span>
                <span><?php echo formatPrice($original_amount); ?></span>
            </div>
            <?php if (!empty($order['discount_type']) && $order['discount_type'] !== 'none'): ?>
            <div class="total-row" style="color: green;">
                <span><?php echo $order['discount_type'] === 'pwd' ? 'PWD' : 'SENIOR CITIZEN'; ?> DISCOUNT (20%):</span>
                <span>-<?php echo formatPrice($order['discount_amount']); ?></span>
            </div>
            <?php endif; ?>
            <div class="total-row grand">
                <span>TOTAL:</span>
                <span><?php echo formatPrice($order['total_amount']); ?></span>
            </div>
            <?php if (!empty($order['amount_tendered'])): ?>
            <div class="total-row" style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed #000;">
                <span>CASH TENDERED:</span>
                <span><?php echo formatPrice($order['amount_tendered']); ?></span>
            </div>
            <div class="total-row" style="font-weight: bold;">
                <span>CHANGE:</span>
                <span><?php echo formatPrice($order['change_amount']); ?></span>
            </div>
            <?php endif; ?>
        </div>

        <div class="footer">
            <p>Thank you for your order!</p>
            <p>Please come again!</p>
            <p style="margin-top: 10px;">***** END OF RECEIPT *****</p>
        </div>
    </div>

    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
