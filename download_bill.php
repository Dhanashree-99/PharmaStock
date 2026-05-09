<?php
require_once 'includes/db_connect.php';

if (!isset($_GET['order_id'])) die("Error: No Order ID provided.");
$order_id = $_GET['order_id'];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id");
$stmt->execute([':id' => $order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt_items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = :order_id");
$stmt_items->execute([':order_id' => $order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Courier New', Courier, monospace; background: white; padding: 20px; display: flex; flex-direction: column; align-items: center; }
        .invoice-box { width: 100%; max-width: 600px; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px; }
        .header { text-align: center; border-bottom: 2px dashed #cbd5e0; padding-bottom: 20px; margin-bottom: 20px; }
        .header h1 { color: #48bb78; margin: 0; font-size: 28px; font-family: Arial, sans-serif; }
        .details { margin-bottom: 30px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px 0; border-bottom: 1px solid #e2e8f0; text-align: left; }
        .text-right { text-align: right; }
        .total-row td { font-size: 18px; font-weight: bold; border-top: 2px solid #2d3748; padding-top: 15px; }
        .btn-print { background: #3182ce; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-bottom: 20px; font-size: 16px; }
        @media print { .no-print { display: none !important; } .invoice-box { border: none; } }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-print no-print">🖨️ Print / Save PDF</button>

    <div class="invoice-box">
        <div class="header">
            <h1 style="white-space: nowrap; margin-left: 30px; margin-top: 20px; font-size: 30px;">
                <span style="color: #48bb78;">Pharma</span><span style="color: #00BFFF;">Stock</span>
            </h1>
            <p style="margin: 5px 0;">Tax Invoice / Receipt</p>
        </div>
        <div class="details">
            <strong>Order ID:</strong> #PS-<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?><br>
            <strong>Date:</strong> <?= date('d F Y, h:i A', strtotime($order['order_date'])) ?><br>
            <strong>Customer:</strong> <?= htmlspecialchars($order['customer_name']) ?><br>
            <strong>Mobile:</strong> <?= htmlspecialchars($order['mobile']) ?><br>
            <strong>Payment Mode:</strong> <?= htmlspecialchars($order['payment_type']) ?><br>
        </div>
        <table>
            <thead>
                <tr><th>Item</th><th style="text-align: center;">Qty</th><th class="text-right">Amount</th></tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['medicine_name']) ?></td>
                    <td style="text-align: center;"><?= $item['quantity'] ?></td>
                    <td class="text-right">₹<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total-row"><td colspan="2" class="text-right">Grand Total:</td><td class="text-right">₹<?= number_format($order['total_amount'], 2) ?></td></tr>
            </tbody>
        </table>
    </div>
</body>
</html>