<?php
session_start();

// Security Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db_connect.php';

// Check if ID is provided
if (!isset($_GET['id'])) {
    die("Error: No Order ID provided.");
}

$order_id = $_GET['id'];

// 1. Fetch main order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id");
$stmt->execute([':id' => $order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Error: Order not found.");
}

// 2. Fetch the specific medicines inside this order
// Notice we changed oi.price_at_purchase to oi.price
// 2. Fetch the specific medicines inside this order
// We use a LEFT JOIN on the medicine_name to try and get the category!
$stmt_items = $pdo->prepare("
    SELECT oi.quantity, oi.price, oi.medicine_name, m.category 
    FROM order_items oi 
    LEFT JOIN medicines m ON oi.medicine_name = m.name 
    WHERE oi.order_id = :order_id
");
$stmt_items->execute([':order_id' => $order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>View Order Details - PharmaStock</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #edf2f7;
            padding: 40px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        h1 {
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
            color: #2d3748;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: #069f36;
            text-decoration: none;
            font-weight: bold;
        }

        .back-btn:hover {
            color: #0aa7dc;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            background: #f8fafc;
            padding: 20px;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background-color: #f8f9fa;
            color: #4a5568;
        }

        .total-row {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
            color: #2d3748;
        }
    </style>
</head>

<body>

    <div class="container">
        <a href="admin.php?view=orders" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back to Dashboard</a>

        <h1>Order #MED-<?= str_pad($order['id'], 5, "0", STR_PAD_LEFT) ?> Details</h1>

        <div class="details-grid">
            <div>
                <p><strong>Customer:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                <p><strong>Mobile:</strong> <?= htmlspecialchars($order['mobile']) ?></p>
                <p><strong>Age/Gender:</strong> <?= htmlspecialchars($order['age']) ?>y, <?= htmlspecialchars($order['gender']) ?></p>
            </div>
            <div>
                <p><strong>Date:</strong> <?= date('d M Y, h:i A', strtotime($order['order_date'])) ?></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?></p>
                <p><strong>Payment:</strong> <?= (isset($order['payment_type']) && $order['payment_type'] == 'Online') ? 'Online (QR)' : 'Cash on Delivery' ?></p>
            </div>
        </div>

        <h3>Items Ordered:</h3>
        <table>
            <thead>
                <tr>
                    <th>Medicine Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Price/Unit</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grand_total = 0;
                foreach ($items as $item):
                    // Using 'price' instead of 'price_at_purchase'
                    $subtotal = $item['quantity'] * $item['price'];
                    $grand_total += $subtotal;
                ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($item['medicine_name']) ?></strong></td>
                        <td><?= htmlspecialchars($item['category'] ?? 'N/A') ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
                        <td><strong>₹<?= number_format($subtotal, 2) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-row">
            Grand Total: <span style="color: #38a169;">₹<?= number_format($grand_total, 2) ?></span>
        </div>
    </div>

</body>

</html>