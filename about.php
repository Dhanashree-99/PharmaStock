<?php
session_start();

// We initialize these as empty strings so the sidebar doesn't throw any errors!
$search_query = '';
$category_filter = '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>About Us - PharmaStock</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Sidebar Dropdown Styles (Copied from index.php so it matches!) */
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

        .dropdown-btn:hover {
            background-color: #2d3748;
            color: white;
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

        .logo-icon {
            font-size: 28px;
            margin-right: 10px;
        }

        /* About Page Specific Styles */
        .about-container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin: 20px;
            line-height: 1.8;
            color: #4a5568;
        }

        .about-container h1 {
            color: #2d3748;
            margin-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }

        .lead-text {
            font-size: 18px;
            color: #2d3748;
            font-weight: bold;
            margin-bottom: 20px;
        }

        /* Grid for "Why Choose Us" features */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }

        .feature-box {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: transform 0.3s;
        }

        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.05);
        }

        .feature-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .feature-box h3 {
            color: #2d3748;
            margin-bottom: 10px;
        }

        .gradient-heading {
            background: linear-gradient(315deg, #03e5b7 0%, #037ade 74%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: transparent;
            display: inline-block;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="logo-container">
            <h2 style="margin-left: 25px; margin-top: 20px; font-size: 30px;">
                <span style="color: #48bb78;">Pharma</span><span style="color: #00BFFF;">Stock</span>
            </h2>
        </div>

        <a href="index.php">🏠 Home</a>
        <a href="index.php#medicines">💊 Medicines</a>
        <a href="cart.php">🛒 Cart</a>
        <a href="order_history.php">📦 Order History</a>
        <a href="contact.php">📞 Contact Us</a>

        <a href="about.php" style="border-left: 4px solid #48bb78; color: white; background-color: #2d3748;">ℹ️ About Store</a>
    </div>

    <div class="main-content">

        <div class="about-container">
           <h1 class="gradient-heading">About PharmaStock</h1>
            <p class="lead-text">Your health is our priority. We bring the pharmacy to your doorstep.</p>

            <p>Founded with the mission to make healthcare accessible to everyone, <strong>PharmaStock</strong> is your trusted neighborhood digital pharmacy. We understand that when you or your loved ones are unwell, the last thing you want to do is wait in a long line at a physical store. That is why we have bridged the gap between premium healthcare and modern technology.</p>

            <p>Our intelligent platform doesn't just sell medicines; it helps you understand them. Powered by advanced AI, we provide instant, easy-to-read medical summaries so you always know exactly what you are taking and how it helps.</p>

            <div class="features-grid">
                <div class="feature-box">
                    <div class="feature-icon">🛡️</div>
                    <h3>100% Genuine</h3>
                    <p style="font-size: 14px;">We source our inventory directly from verified manufacturers and trusted distributors. No fakes, ever.</p>
                </div>

                <div class="feature-box">
                    <div class="feature-icon">⚡</div>
                    <h3>Lightning Fast</h3>
                    <p style="font-size: 14px;">With our streamlined checkout and dynamic QR payments, your order goes from cart to dispatch in minutes.</p>
                </div>

                <div class="feature-box">
                    <div class="feature-icon">📩</div>
                    <h3>Smart Restock</h3>
                    <p style="font-size: 14px;">Never miss your essentials. Request out-of-stock medicines, and we'll WhatsApp you the moment they arrive.</p>
                </div>
            </div>

            <div style="margin-top: 40px; text-align: center; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                <p>Have questions? We are always here to help.</p>
                <a href="contact.php" style="display: inline-block; margin-top: 10px; padding: 10px 20px; background: #3182ce; color: white; text-decoration: none; border-radius: 5px; font-weight: bold;">Get in Touch</a>
            </div>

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
</body>

</html>