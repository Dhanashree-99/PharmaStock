<?php
// 1. Connect to Database
require_once 'includes/db_connect.php';

$feedback_message = "";

// 2. If the form is submitted, save the message!
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    
    try {
        $sql = "INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':message' => $message
        ]);
        
        $feedback_message = "<div class='success-alert'>Thank you, " . htmlspecialchars($name) . "! Your message has been sent to our pharmacy team. We will reply to your email shortly.</div>";
    } catch(PDOException $e) {
        $feedback_message = "<div class='error-alert'>Error saving message: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - PharmaStock</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .contact-container { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 600px; margin: 40px auto; }
        .contact-container h1 { color: #2d3748; margin-bottom: 10px; text-align: center; }
        .contact-container p { color: #718096; text-align: center; margin-bottom: 30px; }
        
        .contact-form input, .contact-form textarea { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #cbd5e0; border-radius: 4px; box-sizing: border-box; font-family: inherit; }
        .submit-btn { background: #3182ce; color: white; padding: 15px; border: none; width: 100%; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .submit-btn:hover { background: #2b6cb0; }
        
        .success-alert { background-color: #c6f6d5; border-left: 4px solid #48bb78; color: #22543d; padding: 15px; margin-bottom: 20px; border-radius: 4px; font-weight: bold; text-align: center; }
        .error-alert { background-color: #fed7d7; border-left: 4px solid #e53e3e; color: #742a2a; padding: 15px; margin-bottom: 20px; border-radius: 4px; text-align: center; }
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
        <a href="index.php#medicines">💊 Medicines</a>
        <a href="cart.php">🛒 Cart</a>
        <a href="order_history.php">📦 Order History</a>
        <a href="contact.php" style="border-left: 4px solid #48bb78; color: white; background-color: #2d3748;">📞 Contact Us</a>
        <a href="about.php">ℹ️ About Store</a>
    </div>

    <div class="main-content">
        
        <div class="contact-container">
            <h1>Get in Touch</h1>
            <p>Have a question about a medicine or your order? Drop us a message below.</p>
            
            <?= $feedback_message ?>
            
            <form action="contact.php" method="POST" class="contact-form">
                <input type="text" name="name" required placeholder="Your Full Name">
                <input type="email" name="email" required placeholder="Your Email Address">
                <textarea name="message" rows="6" required placeholder="How can we help you today?"></textarea>
                
                <button type="submit" class="submit-btn">Send Message</button>
            </form>
        </div>

    </div>

</body>
</html>