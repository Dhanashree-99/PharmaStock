<?php
// 1. Connect to the database
require_once 'includes/db_connect.php';

// 2. Check if the user is searching or filtering by category
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? trim($_GET['category']) : '';

// 3. Build the smart SQL Query
$sql = "SELECT * FROM medicines WHERE 1=1";
$params = [];

// If they typed something in the search bar...
if ($search_query !== '') {
    $sql .= " AND name LIKE :search";
    $params[':search'] = "%" . $search_query . "%";
}

// If they clicked a category...
if ($category_filter !== '') {
    $sql .= " AND category = :category";
    $params[':category'] = $category_filter;
}

$sql .= " ORDER BY id DESC";

// 4. Fetch the results
try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching medicines: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PharmaStock - Genuine Products</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .category-title {
            font-size: 14px;
            color: #a0aec0;
            margin: 20px 0 10px 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .active-filter {
            border-left: 4px solid #48bb78 !important;
            color: white !important;
            background-color: #2d3748;
        }

        .search-form {
            display: flex;
            padding: 0 15px;
            margin-bottom: 20px;
        }

        .search-form input {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: none;
            outline: none;
        }

        /* Dropdown Styles */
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

        /* --- NEW FOOTER STYLES --- */
        .footer {
            background: rgba(15, 15, 35, 0.95);
            border-top: 1px solid rgba(81, 110, 238, 0.2);
            padding: 2rem 0;
            margin-top: 50px;
            /* Pushes the footer down away from the medicines */
            border-radius: 8px;
            /* Optional: curves the edges slightly to match the site */
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .footer-text p {
            color: #b0b0b0;
            margin: 0;
        }

        .footer-social {
            display: flex;
            gap: 1rem;
        }

        .social-link {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #1a1a2e;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 20px;
            color: #00BFFF;
            transition: 0.3s;
            text-decoration: none;
        }

        .social-link:hover {
            background: #48bb78;
            color: white;
            box-shadow: 0 0 15px rgba(72, 187, 120, 0.6);
        }

        /* Mobile responsive for footer */
        @media (max-width: 768px) {
            .footer-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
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

        <form action="index.php" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search medicines..." value="<?= htmlspecialchars($search_query) ?>">
        </form>

        <a href="index.php" class="<?= ($category_filter == '' && $search_query == '') ? 'active-filter' : '' ?>">🏠 All Medicines</a>

        <button class="dropdown-btn" onclick="toggleCategories()" style="padding-left: 25px; margin-top:7px; height: 50px;">
            🔖 Categories <span id="arrow" style="float: right;">▼</span>
        </button>

        <div class="dropdown-container" id="categoryMenu">
            <a href="index.php?category=Tablet" class="<?= ($category_filter == 'Tablet') ? 'active-filter' : '' ?>">💊 Tablets</a>
            <a href="index.php?category=Syrup" class="<?= ($category_filter == 'Syrup') ? 'active-filter' : '' ?>">🧪 Syrups</a>
            <a href="index.php?category=Capsule" class="<?= ($category_filter == 'Capsule') ? 'active-filter' : '' ?>">💊 Capsules</a>
            <a href="index.php?category=Injection" class="<?= ($category_filter == 'Injection') ? 'active-filter' : '' ?>">💉 Injections</a>
            <a href="index.php?category=First Aid" class="<?= ($category_filter == 'First Aid') ? 'active-filter' : '' ?>">🩹 First Aid</a>
        </div>

        <a href="cart.php">🛒 Cart</a>
        <a href="order_history.php">📦 Order History</a>
        <a href="contact.php">📞 Contact Us</a>
        <a href="about.php">ℹ️ About Store</a>
    </div>

    <div class="main-content">

        <div class="hero">
            <h1 style="font-size: 30px; font-weight: 700; margin-top: 0px; margin-bottom: 10px; color: #ffffff;">
                Your Trusted Online Medical Store
            </h1>

            <p style="font-size: 14px; color: #e2e8f0; margin-bottom: 20px;">
                <span style="margin: 0 10px;">✨ 100% Genuine</span> <span style="opacity: 0.4;">|</span>
                <span style="margin: 0 10px;">🕒 24/7 Support</span> <span style="opacity: 0.4;">|</span>
                <span style="margin: 0 10px;">🚀 Fast Delivery</span>
            </p>

            <a href="about.php" style="display: inline-block; background: white; color: #2b6cb0; padding: 8px 22px; border-radius: 50px; text-decoration: none; font-weight: bold; font-size: 13px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); transition: 0.3s;">
                Explore Store
            </a>
        </div>

        <h2 id="medicines" style="margin-bottom: 20px;">
            <?php
            if ($search_query !== '') echo "Search Results for '" . htmlspecialchars($search_query) . "'";
            elseif ($category_filter !== '') echo htmlspecialchars($category_filter) . "s";
            else echo "All Medicines";
            ?>
        </h2>

        <div class="medicine-grid">

            <?php if (count($medicines) > 0): ?>
                <?php foreach ($medicines as $med): ?>
                    <div class="medicine-card">
                        <img src="<?= htmlspecialchars($med['image_url']) ?>" alt="<?= htmlspecialchars($med['name']) ?>">
                        <h3><?= htmlspecialchars($med['name']) ?></h3>
                        <div class="price">₹<?= number_format($med['price'], 2) ?></div>
                        <div class="short-use">"<?= htmlspecialchars($med['short_use']) ?>"</div>

                        <?php if ($med['stock_status'] == 1): ?>
                            <div class="stock-in">● IN STOCK</div>
                            <a href="medicine_details.php?id=<?= $med['id'] ?>" class="btn">View & Order</a>
                        <?php else: ?>
                            <div class="stock-out">● OUT OF STOCK</div>
                            <a href="medicine_details.php?id=<?= $med['id'] ?>" class="btn" style="background-color: #6869bf ; font: black;">Request Restock</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="background: white; padding: 30px; border-radius: 8px; grid-column: 1 / -1; text-align: center;">
                    <h3 style="color: #4a5568;">No medicines found!</h3>
                    <p style="color: #718096; margin-top: 10px;">Try a different search term or category.</p>
                    <a href="index.php" style="display: inline-block; margin-top: 15px; color: #3182ce; text-decoration: none;">Clear Filters</a>
                </div>
            <?php endif; ?>

        </div>

        <footer class="footer">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-text">
                        <p>&copy; PharmaStock_2026. All rights reserved.</p>
                    </div>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/share/1JYeas26Mp/" class="social-link" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                        <a href="https://www.instagram.com/dhanashree__2610?igsh=MWJ0eHVianF4YzlweA==" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://maps.app.goo.gl/zASNcotWLma5jWAk9" class="social-link" target="_blank"><i class="fa-solid fa-location-arrow"></i></a>

                    </div>
                </div>
            </div>
        </footer>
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

        // Optional trick: If a category is currently active, keep the menu open!
        <?php if ($category_filter !== ''): ?>
            document.getElementById("categoryMenu").style.display = "block";
            document.getElementById("arrow").innerHTML = "▲";
        <?php endif; ?>
    </script>

</body>

</html>