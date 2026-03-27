<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

requireAdmin();

// Get order ID
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$order_id) {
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
    <title>Receipt - Order #<?php echo htmlspecialchars($order['order_number']); ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            padding: 20px;
            max-width: 400px;
            margin: 0 auto;
        }
        
        .receipt {
            border: 2px solid #000;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px dashed #000;
            padding-bottom: 15px;
        }
        
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 12px;
            margin: 3px 0;
        }
        
        .section {
            margin: 15px 0;
        }
        
        .section-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
            text-decoration: underline;
        }
        
        .order-info {
            font-size: 12px;
            line-height: 1.6;
        }
        
        .items-table {
            width: 100%;
            margin: 15px 0;
            font-size: 12px;
        }
        
        .items-table th {
            text-align: left;
            border-bottom: 1px solid #000;
            padding: 5px 0;
        }
        
        .items-table td {
            padding: 8px 0;
            vertical-align: top;
        }
        
        .items-table .item-name {
            width: 60%;
        }
        
        .items-table .item-qty {
            width: 15%;
            text-align: center;
        }
        
        .items-table .item-price {
            width: 25%;
            text-align: right;
        }
        
        .total-section {
            border-top: 2px solid #000;
            margin-top: 10px;
            padding-top: 10px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin: 5px 0;
        }
        
        .total-row.grand-total {
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 2px double #000;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px dashed #000;
            font-size: 12px;
        }
        
        .print-button {
            display: block;
            margin: 20px auto;
            padding: 10px 30px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        
        .print-button:hover {
            background: #0056b3;
        }
        
        @media print {
            body {
                padding: 0;
            }
            
            .receipt {
                border: none;
            }
            
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <button class="print-button" onclick="window.print()">🖨️ Print Receipt</button>
    
    <div class="receipt">
        <div class="header">
            <h1>KOKOK CHICKEN INASAL</h1>
            <p>#13 Gen. Emilio Aguinaldo St.</p>
            <p>Poblacion, Malasiqui, Pangasinan</p>
            <p>Tel: (075) 123-4567</p>
        </div>
        
        <div class="section">
            <div class="section-title">ORDER DETAILS</div>
            <div class="order-info">
                <strong>Order #:</strong> <?php echo htmlspecialchars($order['order_number']); ?><br>
                <strong>Date:</strong> <?php echo formatDateTime($order['created_at']); ?><br>
                <strong>Status:</strong> <?php echo strtoupper($order['status']); ?>
                <?php if (!empty($order['order_type'])): ?>
                    <br><strong>Type:</strong> <?php echo strtoupper(str_replace('-', ' ', $order['order_type'])); ?>
                <?php endif; ?>
                <?php if (!empty($order['table_number'])): ?>
                    <br><strong>Table:</strong> <?php echo htmlspecialchars($order['table_number']); ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">CUSTOMER INFORMATION</div>
            <div class="order-info">
                <strong>Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?>
                <?php if (!empty($order['customer_phone'])): ?>
                    <br><strong>Phone:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?>
                <?php endif; ?>
                <?php if (!empty($order['customer_email'])): ?>
                    <br><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?>
                <?php endif; ?>
                <?php if (!empty($order['customer_address'])): ?>
                    <br><strong>Address:</strong> <?php echo htmlspecialchars($order['customer_address']); ?>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="section">
            <div class="section-title">ORDER ITEMS</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th class="item-name">Item</th>
                        <th class="item-qty">Qty</th>
                        <th class="item-price">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                    <tr>
                        <td class="item-name">
                            <?php echo htmlspecialchars($item['item_name']); ?>
                            <?php if ($item['special_notes']): ?>
                                <br><small style="font-size: 10px;">* <?php echo htmlspecialchars($item['special_notes']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td class="item-qty"><?php echo $item['quantity']; ?></td>
                        <td class="item-price">₱<?php echo number_format($item['subtotal'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php if ($order['special_instructions']): ?>
        <div class="section">
            <div class="section-title">SPECIAL INSTRUCTIONS</div>
            <div class="order-info">
                <?php echo nl2br(htmlspecialchars($order['special_instructions'])); ?>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="total-section">
            <?php
                $original_amount = $order['total_amount'] + ($order['discount_amount'] ?? 0);
            ?>
            <div class="total-row">
                <span>Subtotal:</span>
                <span>₱<?php echo number_format($original_amount, 2); ?></span>
            </div>
            <?php if (!empty($order['discount_type']) && $order['discount_type'] !== 'none'): ?>
            <div class="total-row" style="color: green;">
                <span><?php echo $order['discount_type'] === 'pwd' ? 'PWD' : 'Senior Citizen'; ?> Discount (20%):</span>
                <span>-₱<?php echo number_format($order['discount_amount'], 2); ?></span>
            </div>
            <?php endif; ?>
            <div class="total-row grand-total">
                <span>TOTAL:</span>
                <span>₱<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
            <?php if (!empty($order['amount_tendered'])): ?>
            <div class="total-row" style="margin-top: 8px; padding-top: 8px; border-top: 1px dashed #000;">
                <span>Cash Tendered:</span>
                <span>₱<?php echo number_format($order['amount_tendered'], 2); ?></span>
            </div>
            <div class="total-row" style="font-weight: bold;">
                <span>Change:</span>
                <span>₱<?php echo number_format($order['change_amount'], 2); ?></span>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="footer">
            <p><strong>Thank you for your order!</strong></p>
            <p>Please come again!</p>
            <p style="margin-top: 10px; font-size: 10px;">
                This is an official receipt from<br>
                Kokok Chicken Inasal Online Ordering System
            </p>
        </div>
    </div>
    
    <script>
        // Auto-print dialog on page load (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
