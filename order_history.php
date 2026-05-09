<?php
require_once 'includes/db_connect.php';

$orders = [];
$mobile = isset($_GET['mobile']) ? trim($_GET['mobile']) : '';

if ($mobile !== '') {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE mobile = :mobile ORDER BY order_date DESC");
    $stmt->execute([':mobile' => $mobile]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order History - PharmaStock</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Exact same UI styles to keep the page consistent */
        .dropdown-btn {
            padding: 10px 15px;
            text-decoration: none;
            font-size: 16px;
            color: #a0aec0;
            display: block;
            width: 100%;
            border: none;
            background: none;
            text-align: left;
            cursor: pointer;
            outline: none;
            transition: 0.3s;
            margin-bottom: 5px;
            border-radius: 5px;
            font-weight: bold;
        }

        .dropdown-container {
            display: none;
            background-color: #1a202c;
            padding-left: 15px;
            border-left: 2px solid #2d3748;
            margin-left: 10px;
        }

        .dropdown-container a {
            font-size: 14px;
            padding: 8px 15px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .active-filter {
            border-left: 4px solid #48bb78 !important;
            color: white !important;
            background-color: #2d3748;
        }

        /* History Specific Styles */
        .history-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            margin-top: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .history-search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .history-search-box input {
            flex: 1;
            padding: 12px;
            border: 1px solid #cbd5e0;
            border-radius: 4px;
            font-size: 16px;
        }

        .history-search-box button {
            padding: 12px 25px;
            background: #458cce;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .order-card {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            background: #f8fafc;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .btn-download {
            background: #48bb78;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
            display: inline-block;
        }

        .btn-download:hover {
            background: #38a169;
        }

        /* MODAL STYLES */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 650px;
            height: 85vh;
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            padding: 15px 20px;
            background: #2d3748;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 18px;
        }

        .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 28px;
            cursor: pointer;
            line-height: 1;
        }

        .close-btn:hover {
            color: #fc8181;
        }

        .modal-body {
            flex: 1;
            width: 100%;
            border: none;
            background: #f7fafc;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="logo-container">
            <h2 style="white-space: nowrap; margin-left: 30px; margin-top: 20px; font-size: 30px;">
                <span style="color: #48bb78;">Pharma</span><span style="color: #00BFFF;">Stock</span>
            </h2>
        </div>

        <a href="index.php" style="margin-top: 20px;">🏠 All Medicines</a>

        <button class="dropdown-btn" onclick="toggleCategories()" style="padding-left: 25px; margin-top:7px; height: 50px;">
            🔖 Categories <span id="arrow" style="float: right;">▼</span>
        </button>

        <div class="dropdown-container" id="categoryMenu">
            <a href="index.php?category=Tablet">💊 Tablets</a>
            <a href="index.php?category=Syrup">🧪 Syrups</a>
            <a href="index.php?category=Capsule">💊 Capsules</a>
            <a href="index.php?category=Injection">💉 Injections</a>
            <a href="index.php?category=First Aid">🩹 First Aid</a>
        </div>

        <a href="cart.php">🛒 Cart</a>
        <a href="order_history.php" class="active-filter">📦 Order History</a>
        <a href="contact.php">📞 Contact Us</a>
        <a href="about.php">ℹ️ About Store</a>
    </div>

    <div class="main-content">
        <div class="hero">
            <h1>Your Order History</h1>
            <p>Track your past purchases and download bills securely.</p>
        </div>

        <div class="history-container">
            <form method="GET" action="order_history.php" class="history-search-box">
                <input type="tel" name="mobile" required placeholder="Enter your 10-digit mobile number" value="<?= htmlspecialchars($mobile) ?>">
                <button type="submit">🔍 Find Orders</button>
            </form>

            <?php if ($mobile !== ''): ?>
                <?php if (count($orders) > 0): ?>
                    <h3 style="margin-bottom: 15px; color: #2d3748;">Found <?= count($orders) ?> Order(s)</h3>

                    <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div>
                                    <strong style="font-size: 18px; color: #2d3748;">Order ID: #PS-<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></strong><br>
                                    <small style="color: #718096;"><?= date('d M Y, h:i A', strtotime($order['order_date'])) ?></small>
                                </div>
                                <div style="text-align: right;">
                                    <span style="background: #ebf8ff; color: #3182ce; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold;"><?= htmlspecialchars($order['status']) ?></span><br>
                                    <strong style="font-size: 18px; color: #2d3748; display: inline-block; margin-top: 5px;">Total: ₹<?= number_format($order['total_amount'], 2) ?></strong>
                                </div>
                            </div>

<button onclick="openBill(<?= $order['id'] ?>)" class="btn-download" style="border:none; cursor:pointer;">📄 View & Download Bill</button>                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <div style="background: #fff5f5; color: #c53030; padding: 15px; border-radius: 4px; border: 1px solid #feb2b2;">
                        No orders found for mobile number <strong><?= htmlspecialchars($mobile) ?></strong>.
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function toggleCategories() {
            var menu = document.getElementById("categoryMenu");
            var arrow = document.getElementById("arrow");
            if (menu.style.display === "block") {
                menu.style.display = "none";
                arrow.innerHTML = "▼";
            } else {
                menu.style.display = "block";
                arrow.innerHTML = "▲";
            }
        }
    </script>
    <div id="billModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3>📄 Order Receipt</h3>
                <button class="close-btn" onclick="closeBill()">&times;</button>
            </div>
            <iframe id="billFrame" class="modal-body" src=""></iframe>
        </div>
    </div>

    <script>
        function openBill(orderId) {
            // Put the bill inside the iframe and show the popup
            document.getElementById('billFrame').src = 'download_bill.php?order_id=' + orderId;
            document.getElementById('billModal').style.display = 'flex';
        }

        function closeBill() {
            // Hide the popup and clear the iframe
            document.getElementById('billModal').style.display = 'none';
            document.getElementById('billFrame').src = ''; 
        }

        // Sidebar categories script you already had
        function toggleCategories() {
            var menu = document.getElementById("categoryMenu");
            var arrow = document.getElementById("arrow");
            if (menu.style.display === "block") { menu.style.display = "none"; arrow.innerHTML = "▼"; } 
            else { menu.style.display = "block"; arrow.innerHTML = "▲"; }
        }
    </script>
</body>

</html>