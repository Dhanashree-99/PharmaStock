<?php
require_once 'includes/db_connect.php';

// 1. Initialize the message variable once
$success_msg = "";

// Check which success message to show
if (isset($_GET['requested']) && $_GET['requested'] == 'true') {
    $success_msg = "<div style='display: inline-block; background: #ebf8ff; color: #2b6cb0; padding: 8px 15px; border-radius: 50px; border: 1px solid #bee3f8; margin-bottom: 15px; font-size: 13px;'>📬 Restock Request Sent!</div><br>";
} elseif (isset($_GET['added']) && $_GET['added'] == 'true') {
    $success_msg = "<div style='display: inline-block; background: #c6f6d5; color: #22543d; padding: 12px; border-radius: 4px; margin-bottom: 13px; margin-top: 15px; border-left: 4px solid #48bb78; font-size: 13px;'>✅ Medicine added to cart successfully!</div><br>";
}

// 2. Check if an ID was passed in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No medicine selected.");
}

$id = $_GET['id'];

// 3. Fetch that specific medicine from the database
try {
    $stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $medicine = $stmt->fetch(PDO::FETCH_ASSOC);

    // If someone types a random ID that doesn't exist
    if (!$medicine) {
        die("Medicine not found!");
    }
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($medicine['name']) ?> - PharmaStock</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .details-container {
            display: flex;
            flex-wrap: wrap;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .details-image {
            flex: 1;
            min-width: 300px;
            text-align: center;
        }

        .details-image img {
            max-width: 100%;
            height: 300px;
            object-fit: contain;
        }

        .details-info {
            flex: 1;
            min-width: 300px;
            padding: 0 20px;
        }

        .details-info h1 {
            color: #2d3748;
            margin-bottom: 10px;
        }

        .details-price {
            font-size: 28px;
            color: #38a169;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .details-desc {
            color: #4a5568;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .order-form-card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .order-form-card input,
        .order-form-card select,
        .order-form-card textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #cbd5e0;
            border-radius: 4px;
        }

        .submit-btn {
            background: #3182ce;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }

        .submit-btn:hover {
            background: #2b6cb0;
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
        <a href="index.php">🏠 Home</a>
        <a href="cart.php">🛒 Cart</a>
        <a href="order_history.php">📦 Order History</a>
        <a href="contact.php">📞 Contact Us</a>
        <a href="about.php">ℹ️ About Store</a>
    </div>

    <div class="main-content">
        <a href="index.php" style="color: #3182ce; text-decoration: none; margin-bottom: 20px; display: inline-block;">&larr; Back to all medicines</a>

        <div class="details-container">
            <div class="details-image">
                <img src="<?= htmlspecialchars($medicine['image_url']) ?>" alt="<?= htmlspecialchars($medicine['name']) ?>">
            </div>

            <div class="details-info">
                <h1><?= htmlspecialchars($medicine['name']) ?></h1>
                <div class="details-price">₹<?= number_format($medicine['price'], 2) ?></div>
                <div class="details-desc">
                    <strong>Detailed Description:</strong><br>
                    <?= nl2br(htmlspecialchars($medicine['detailed_history'])) ?>
                </div>

                <?php if ($medicine['stock_status'] == 1): ?>
                    <div class="order-form-card">
                        <h3>Place Your Order</h3>
                        <?= $success_msg ?>
                        <form action="add_to_cart.php" method="POST">
                            <input type="hidden" name="medicine_id" value="<?= $medicine['id'] ?>">
                            <input type="hidden" name="name" value="<?= htmlspecialchars($medicine['name']) ?>">
                            <input type="hidden" name="price" value="<?= $medicine['price'] ?>">
                            <input type="hidden" name="image" value="<?= htmlspecialchars($medicine['image_url']) ?>">

                            <div style="margin-top: 15px; display: flex; align-items: center; background: #fff; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px;">
                                <label style="font-weight: bold; color: #4a5568; margin-right: 15px;">Quantity Needed:</label>
                                <input type="number" name="quantity" value="1" min="1" max="20" required style="width: 80px; padding: 8px; border: 1px solid #cbd5e0; border-radius: 4px; font-size: 16px; margin: 0;">
                            </div>

                            <div style="display: flex; gap: 10px; margin-top: 15px;">
                                <button type="submit" name="action" value="add" class="submit-btn" style="background: #e53e3e; flex: 1;">🛒 Add to Cart</button>
                                <button type="submit" name="action" value="buy" class="submit-btn" style="background: #38a169; flex: 1;">⚡ Buy Now</button>
                            </div>
                        </form>
                    </div>

                <?php else: ?>
                    <div class="order-form-card" style="background: #fff5f5; border: 1px solid #feb2b2;">
                        <h3 style="color: #eb5858;">❌ Out of Stock</h3>
                        <p style="font-size: 14px; color: #718096; margin-bottom: 15px; margin-top: 10px;">This item is currently unavailable. Request it below and we will notify you when it arrives.</p>

                        <?= $success_msg ?>

                        <form action="process_request.php" method="POST">
                            <input type="hidden" name="medicine_id" value="<?= $medicine['id'] ?>">
                            <input type="text" name="customer_name" required placeholder="Your Full Name" style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #cbd5e0; border-radius: 4px;">
                            <input type="tel" name="mobile" required placeholder="Your 10-digit Mobile Number" pattern="[0-9]{10}" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #cbd5e0; border-radius: 4px;">
                            <button type="submit" class="submit-btn" style="background: #51a3e5; width: 100%;">Request for order</button>
                        </form>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

</body>

</html>