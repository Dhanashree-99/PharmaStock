<?php
session_start();

// Handle clearing the cart
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total_price = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Cart - PharmaStock</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .cart-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin: 20px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 0;
        }

        .cart-item img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 5px;
        }

        .item-details {
            flex: 1;
            margin-left: 20px;
        }

        .item-price {
            font-weight: bold;
            color: #38a169;
            text-align: right;
            min-width: 100px;
        }

        .cart-total {
            text-align: right;
            font-size: 24px;
            font-weight: bold;
            margin-top: 20px;
            color: #2d3748;
        }

        .checkout-btn {
            background: #3182ce;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            margin-top: 20px;
        }

        .clear-btn {
            color: #e53e3e;
            text-decoration: none;
            font-size: 14px;
            float: right;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="logo-container">
            <h2 style="white-space: nowrap; margin-left: 5px; margin-top: 20px; font-size: 30px;">
                <span style="color: #48bb78;">Pharma</span><span style="color: #00BFFF;">Stock</span>
            </h2>

        </div>
        <a href="index.php">🏠 Continue Shopping</a>
        <a href="cart.php" style="border-left: 4px solid #48bb78; color: white; background-color: #2d3748;">🛒 View Cart (<?= count($cart_items) ?>)</a>
        <a href="order_history.php">📦 Order History</a>
        <a href="contact.php">📞 Contact Us</a>
        <a href="about.php">ℹ️ About Store</a>
    </div>

    <div class="main-content">
        <h1>Your Shopping Cart</h1>

        <div class="cart-container">
            <?php if (count($cart_items) > 0): ?>

                <div style="display: flex; justify-content: flex-end; border-bottom: 2px solid #e2e8f0; padding-bottom: 15px; margin-bottom: 15px;">
                    <a href="cart.php?clear=true" onclick="return confirm('Are you sure you want to empty your cart?')"
                        style="color: #e53e3e; background: #fff5f5; border: 1px solid #fed7d7; padding: 8px 15px; border-radius: 4px; text-decoration: none; font-size: 14px; font-weight: bold;">
                        🗑️ Empty Cart
                    </a>
                </div>

                <?php foreach ($cart_items as $item): ?>
                    <?php
                    $subtotal = $item['price'] * $item['quantity'];
                    $total_price += $subtotal;
                    ?>
                    <div class="cart-item" style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e2e8f0; padding: 20px 0;">

                        <div style="display: flex; align-items: center; flex: 1;">
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="Medicine" style="width: 70px; height: 70px; object-fit: contain; border-radius: 5px; border: 1px solid #edf2f7; padding: 5px;">

                            <div class="item-details" style="margin-left: 20px;">
                                <h3 style="margin: 0 0 5px 0; font-size: 18px; color: #2d3748;"><?= htmlspecialchars($item['name']) ?></h3>
                                <div style="color: #718096; font-size: 15px;">
                                    Quantity: <strong><?= $item['quantity'] ?></strong>
                                    <span style="color: #a0aec0; font-size: 13px; margin-left: 10px;">(₹<?= number_format($item['price'], 2) ?> each)</span>
                                </div>
                            </div>
                        </div>

                        <div class="item-actions" style="display: flex; flex-direction: column; align-items: flex-end; gap: 10px; min-width: 120px;">
                            <div class="item-price" style="font-size: 20px; font-weight: bold; color: #38a169;">
                                ₹<?= number_format($subtotal, 2) ?>
                            </div>
                            <a href="remove_from_cart.php?id=<?= $item['id'] ?>" onclick="return confirm('Remove this item from cart?')"
                                style="color: #e53e3e; text-decoration: none; font-size: 13px; font-weight: bold; border: 1px solid #fed7d7; padding: 5px 12px; border-radius: 4px; background: #fff5f5;">
                                 Remove
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="checkout-area" style="display: flex; flex-direction: column; align-items: flex-end; margin-top: 30px; padding-top: 20px;">
                    <div class="cart-total" style="font-size: 24px; font-weight: bold; color: #2d3748; margin-bottom: 15px;">
                        Grand Total: ₹<?= number_format($total_price, 2) ?>
                    </div>
                    <a href="checkout.php" style="background: #3182ce; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px;">
                        Proceed to Checkout ➡️
                    </a>
                </div>

            <?php else: ?>
                <div style="text-align: center; padding: 50px 20px; color: #718096;">
                    <div style="font-size: 50px; margin-bottom: 20px;">🛒</div>
                    <h3 style="color: #2d3748; margin-bottom: 10px;">Your cart is empty!</h3>
                    <p style="margin-bottom: 25px;">Looks like you haven't added any medicines yet.</p>
                    <a href="index.php" style="background: #3182ce; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Browse Medicines</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>