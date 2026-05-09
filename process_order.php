<?php
// 1. Connect to Database
require_once 'includes/db_connect.php';

// 2. Check if the QR Code Library exists (from Phase 5)
$qr_library_exists = file_exists('vendor/autoload.php');
if ($qr_library_exists) {
    require_once 'vendor/autoload.php';
}

// 3. Make sure data was actually submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request. Please order through the website.");
}

// 4. Collect all the data from the form
$medicine_id = $_POST['medicine_id'];
$price = $_POST['price'];
$customer_name = $_POST['customer_name'];
$mobile = $_POST['mobile'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$payment_type = $_POST['payment_type'];

// 5. Save the Order to the Database
try {
    $sql = "INSERT INTO orders (customer_name, mobile, age, gender, address, medicine_id, payment_type) 
            VALUES (:name, :mobile, :age, :gender, :address, :medicine_id, :payment)";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $customer_name,
        ':mobile' => $mobile,
        ':age' => $age,
        ':gender' => $gender,
        ':address' => $address,
        ':medicine_id' => $medicine_id,
        ':payment' => $payment_type
    ]);
    
    // Grab the unique Order Number that MySQL just created
    $order_number = $pdo->lastInsertId();
    
} catch(PDOException $e) {
    die("Error placing order: " . $e->getMessage());
}

// 6. QR Code Logic (If Online Payment)
$qr_image_src = "";
if ($payment_type === "Online" && $qr_library_exists) {
    // Standard UPI Payment String format
    $upi_id = "9096646875@axl"; // Change this to your real UPI ID later
    $store_name = "PharmaStock";
    
    // This string tells Google Pay/PhonePe who to pay and exactly how much
    $upi_string = "upi://pay?pa={$upi_id}&pn={$store_name}&am={$price}&cu=INR";
    
    // Generate the QR Code image
   // Generate the QR Code image (Version 5.x syntax)
    $options = new chillerlan\QRCode\QROptions([
        'version' => 5,
    ]);
    $qrcode = new chillerlan\QRCode\QRCode($options);
    $qr_image_src = $qrcode->render($upi_string);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .success-card { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center; max-width: 500px; }
        .success-icon { color: #48bb78; font-size: 50px; margin-bottom: 20px; }
        h1 { color: #2d3748; margin-bottom: 10px; }
        p { color: #718096; line-height: 1.6; }
        .order-id { font-weight: bold; color: #3182ce; font-size: 18px; margin: 20px 0; }
        .qr-box { margin: 20px auto; padding: 20px; border: 2px dashed #cbd5e0; border-radius: 8px; display: inline-block; }
        .qr-box img { width: 200px; height: 200px; }
        .btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #3182ce; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="success-card">
        <div class="success-icon">✔️</div>
        <h1>Order Received!</h1>
        <p>Thank you, <strong><?= htmlspecialchars($customer_name) ?></strong>. Your order has been securely saved in our system.</p>
        
        <div class="order-id">Order Reference: #MED-<?= str_pad($order_number, 5, "0", STR_PAD_LEFT) ?></div>

        <?php if ($payment_type === "Online"): ?>
            <?php if ($qr_library_exists): ?>
                <h3>Scan to Pay: ₹<?= number_format($price, 2) ?></h3>
                <div class="qr-box">
                    <img src="<?= $qr_image_src ?>" alt="Payment QR Code">
                </div>
                <p style="font-size: 13px; color: #a0aec0;">Use Google Pay, PhonePe, or Paytm.</p>
            <?php else: ?>
                <div style="color: red; margin: 20px 0;">
                    <em>QR Code library not found. Please pay cash on delivery.</em>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <h3 style="color: #38a169;">Payment: Cash on Delivery</h3>
            <p>Please keep ₹<?= number_format($price, 2) ?> ready at the time of delivery.</p>
        <?php endif; ?>

        <a href="index.php" class="btn">Return to Store</a>
    </div>

</body>
</html>