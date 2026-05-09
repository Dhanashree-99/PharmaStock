<?php
session_start();

// 1. Determine which mode we are in (Fast Lane vs Normal Cart)
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'cart';

// 2. Load the correct items based on the mode
if ($mode === 'buynow') {
    if (!isset($_SESSION['buy_now_item'])) {
        header("Location: index.php");
        exit;
    }
    // Make an array containing ONLY our single item
    $cart_items = [ $_SESSION['buy_now_item'] ]; 
} else {
    if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
        header("Location: index.php");
        exit;
    }
    // Load the full shopping cart
    $cart_items = $_SESSION['cart']; 
}

// 3. Calculate the grand total
$total_price = 0;
foreach($cart_items as $item) {
    $total_price += ($item['price'] * $item['quantity']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Secure Checkout - PharmaStock</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .checkout-container { display: flex; flex-wrap: wrap; gap: 30px; margin: 20px; }
        .form-section { flex: 2; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .summary-section { flex: 1; background: #f8f9fa; padding: 25px; border-radius: 8px; border: 1px solid #e2e8f0; height: fit-content; }
        input, select, textarea { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #cbd5e0; border-radius: 4px; box-sizing: border-box; }
        .submit-btn { background: #38a169; color: white; padding: 15px; border: none; width: 100%; border-radius: 4px; font-size: 18px; font-weight: bold; cursor: pointer; }
        .submit-btn:hover { background: #2f855a; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 10px; color: #4a5568; }
        .grand-total { font-size: 20px; font-weight: bold; color: #2d3748; border-top: 2px solid #cbd5e0; padding-top: 15px; margin-top: 15px; display: flex; justify-content: space-between; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-container">
            <h2 style="white-space: nowrap; margin-left: 30px; margin-top: 20px; font-size: 30px;">
                <span style="color: #48bb78;">Pharma</span><span style="color: #00BFFF;">Stock</span>
            </h2>
        </div>
        <a href="<?= ($mode === 'buynow') ? 'index.php' : 'cart.php' ?>">&larr; Back</a>
    </div>

    <div class="main-content">
        <h1>Secure Checkout <?= ($mode === 'buynow') ? '(Fast Lane)' : '' ?></h1>
        
        <div class="checkout-container">
            
            <div class="form-section">
                <h3>Delivery Details</h3>
                <form action="process_cart.php" method="POST">
                    
                    <input type="hidden" name="checkout_mode" value="<?= htmlspecialchars($mode) ?>">
                    <input type="hidden" name="total_amount" value="<?= $total_price ?>">
                    
                    <input type="text" name="customer_name" required placeholder="Full Name">
                    
                    <input type="tel" name="mobile" required placeholder="Mobile Number (e.g., 9876543210)" pattern="[0-9]{10}" maxlength="10" minlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                    
                    <div style="display: flex; gap: 10px;">
                        <input type="number" name="age" required placeholder="Age">
                        <select name="gender" required>
                            <option value="">Gender...</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <textarea name="address" rows="4" required placeholder="Full Delivery Address with Pincode"></textarea>
                    
                    <label style="font-weight: bold; margin-bottom: 10px; display: block;">Payment Method:</label>
                    <select name="payment_type" required>
                        <option value="Cash">Cash on Delivery</option>
                        <option value="Online">Pay Online (Generate QR Code)</option>
                    </select>
                    
                    <button type="submit" class="submit-btn">Place Order (₹<?= number_format($total_price, 2) ?>)</button>
                </form>
            </div>

            <div class="summary-section">
                <h3>Order Summary</h3>
                <hr style="border: 0; border-top: 1px solid #e2e8f0; margin-bottom: 15px;">
                
                <?php foreach($cart_items as $item): ?>
                    <div class="summary-item">
                        <span><?= $item['quantity'] ?>x <?= htmlspecialchars($item['name']) ?></span>
                        <span>₹<?= number_format($item['price'] * $item['quantity'], 2) ?></span>
                    </div>
                <?php endforeach; ?>
                
                <div class="grand-total">
                    <span>Total:</span>
                    <span style="color: #38a169;">₹<?= number_format($total_price, 2) ?></span>
                </div>
            </div>

        </div>
    </div>

</body>
</html>