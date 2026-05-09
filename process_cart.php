<?php
session_start();
require_once 'includes/db_connect.php';

// Check if the QR Code Library exists
$qr_library_exists = file_exists('vendor/autoload.php');
if ($qr_library_exists) {
    require_once 'vendor/autoload.php';
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request.");
}

// 1. Figure out which items to save based on the mode!
$mode = isset($_POST['checkout_mode']) ? $_POST['checkout_mode'] : 'cart';

if ($mode === 'buynow') {
    if (!isset($_SESSION['buy_now_item'])) die("Session expired. Please try again.");
    $items_to_save = [$_SESSION['buy_now_item']];
} else {
    if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) die("Cart is empty.");
    $items_to_save = $_SESSION['cart'];
}

// 2. Grab Customer Details & Validate Mobile Backend
$customer_name = $_POST['customer_name'];
$mobile = trim($_POST['mobile']);

// Ensure it is exactly 10 digits
if (!preg_match('/^[0-9]{10}$/', $mobile)) {
    die("<div style='color: red; text-align: center; margin-top: 50px; font-family: sans-serif;'>
            <h2>Invalid Mobile Number!</h2>
            <p>Please enter exactly 10 digits.</p>
            <a href='javascript:history.back()'>Go Back</a>
         </div>");
}

$age = $_POST['age'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$payment_type = $_POST['payment_type'];
$total_amount = $_POST['total_amount'];

// 3. Save to Database using the Relational Structure
try {
    $pdo->beginTransaction();

    // Step A: Save the main order details
    $sql_order = "INSERT INTO orders (customer_name, mobile, age, gender, address, payment_type, total_amount, status) 
                  VALUES (:name, :mobile, :age, :gender, :address, :payment, :total, 'Processing')";
    $stmt_order = $pdo->prepare($sql_order);
    $stmt_order->execute([
        ':name' => $customer_name,
        ':mobile' => $mobile,
        ':age' => $age,
        ':gender' => $gender,
        ':address' => $address,
        ':payment' => $payment_type,
        ':total' => $total_amount
    ]);

    // Grab the ID for this order
    $order_number = $pdo->lastInsertId();

    // Step B: Loop through the items and save EACH medicine to the 'order_items' table
    $sql_item = "INSERT INTO order_items (order_id, medicine_name, price, quantity) 
                 VALUES (:order_id, :medicine_name, :price, :quantity)";
    $stmt_item = $pdo->prepare($sql_item);

    // Loop through the specific list we decided on in Step 1!
    foreach ($items_to_save as $item) {
        $stmt_item->execute([
            ':order_id' => $order_number,
            ':medicine_name' => $item['name'],
            ':price' => $item['price'],
            ':quantity' => $item['quantity']
        ]);
    }

    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack();
    die("Error placing order: " . $e->getMessage());
}

// 4. Empty ONLY the list we just used!
if ($mode === 'buynow') {
    unset($_SESSION['buy_now_item']);
} else {
    unset($_SESSION['cart']);
}

// 5. QR Code Logic 
$qr_image_src = "";
if ($payment_type === "Online" && $qr_library_exists) {
    $upi_id = "9096646875@axl";
    $store_name = "PharmaStock";

    $upi_string = "upi://pay?pa={$upi_id}&pn={$store_name}&am={$total_amount}&cu=INR";

    $options = new chillerlan\QRCode\QROptions(['version' => 5]);
    $qrcode = new chillerlan\QRCode\QRCode($options);
    $qr_image_src = $qrcode->render($upi_string);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Successful - PharmaStock</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .success-card {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
        }

        .success-icon {
            color: #48bb78;
            font-size: 50px;
            margin-bottom: 20px;
        }

        h1 {
            color: #2d3748;
            margin-bottom: 10px;
        }

        p {
            color: #718096;
            line-height: 1.6;
        }

        .order-id {
            font-weight: bold;
            color: #3182ce;
            font-size: 18px;
            margin: 20px 0;
        }

        .qr-box {
            margin: 20px auto;
            padding: 20px;
            border: 2px dashed #cbd5e0;
            border-radius: 8px;
            display: inline-block;
        }

        .qr-box img {
            width: 200px;
            height: 200px;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #3182ce;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .btn:hover {
            background: #2b6cb0;
        }

        .btn-history {
            background-color: #48bb78;
            margin-left: 10px;
        }

        .btn-history:hover {
            background-color: #38a169;
        }
    </style>
</head>

<body>

    <div class="success-card">
        <div class="success-icon">✔️</div>
        <h1>Order Received!</h1>
        <p>Thank you, <strong><?= htmlspecialchars($customer_name) ?></strong>. Your order has been processed successfully.</p>

        <div class="order-id">Batch Reference: #MED-<?= str_pad($order_number, 5, "0", STR_PAD_LEFT) ?></div>

        <?php if ($payment_type === "Online"): ?>
            <?php if ($qr_library_exists): ?>
                <h3>Scan to Pay Grand Total: ₹<?= number_format($total_amount, 2) ?></h3>
                <div class="qr-box">
                    <img src="<?= $qr_image_src ?>" alt="Payment QR Code">
                </div>
                <p style="font-size: 13px; color: #a0aec0;">Use Google Pay, PhonePe, or Paytm.</p>
            <?php endif; ?>
        <?php else: ?>
            <h3 style="color: #38a169;">Payment: Cash on Delivery</h3>
            <p>Please keep ₹<?= number_format($total_amount, 2) ?> ready at the time of delivery.</p>
        <?php endif; ?>

        <div style="margin-top: 20px;">
            <a href="index.php" class="btn">Return to Store</a>
            <a href="order_history.php?mobile=<?= urlencode($mobile) ?>" class="btn btn-history">View My Bill</a>
        </div>
    </div>

</body>

</html>