<?php
session_start();

// Security Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db_connect.php';

$message = "";

// ==========================================
// HANDLE FORM SUBMISSIONS 
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // ACTION: ADD NEW MEDICINE
    if (isset($_POST['action']) && $_POST['action'] == 'add_medicine') {
        $name = trim($_POST['name']);
        $category = $_POST['category'];
        $price = $_POST['price'];
        $stock_status = $_POST['stock_status'];
        $short_use = trim($_POST['short_use']);
        $detailed_history = trim($_POST['detailed_history']);

        $image_name = time() . '_' . basename($_FILES['medicine_image']['name']);
        $target_dir = "../uploads/";
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES['medicine_image']['tmp_name'], $target_file)) {
            try {
                $sql = "INSERT INTO medicines (name, category, price, image_url, short_use, detailed_history, stock_status) 
                        VALUES (:name, :category, :price, :image_url, :short_use, :detailed_history, :stock_status)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':name' => $name,
                    ':category' => $category,
                    ':price' => $price,
                    ':image_url' => 'uploads/' . $image_name,
                    ':short_use' => $short_use,
                    ':detailed_history' => $detailed_history,
                    ':stock_status' => $stock_status
                ]);
                $message = "<div style='color: #155724; background-color: #d4edda; padding: 10px; border-radius: 5px; margin-bottom: 20px;'>✅ Medicine Added Successfully!</div>";
            } catch (PDOException $e) {
                $message = "<div style='color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 20px;'>❌ Database Error: " . $e->getMessage() . "</div>";
            }
        } else {
            $message = "<div style='color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 20px;'>❌ Failed to upload image.</div>";
        }
    }

    // ACTION: TOGGLE INVENTORY STOCK
    if (isset($_POST['action']) && $_POST['action'] == 'toggle_stock') {
        $med_id = $_POST['medicine_id'];
        $new_status = $_POST['new_status'];
        $stmt = $pdo->prepare("UPDATE medicines SET stock_status = :status WHERE id = :id");
        $stmt->execute([':status' => $new_status, ':id' => $med_id]);
        header("Location: admin.php?view=inventory&updated=true");
        exit;
    }

    // ACTION: MARK REQUEST AS RESTOCKED
    // ACTION: MARK REQUEST AS RESTOCKED
if (isset($_POST['action']) && $_POST['action'] == 'mark_restocked') {
    $req_id = $_POST['request_id'];
    
    // 1. Get the medicine_id associated with this request first
    $stmt_get_med = $pdo->prepare("SELECT medicine_id FROM restock_requests WHERE id = :id");
    $stmt_get_med->execute([':id' => $req_id]);
    $request_data = $stmt_get_med->fetch();
    $med_id = $request_data['medicine_id'];

    // 2. Update the Request status to 'Restocked'
    $stmt1 = $pdo->prepare("UPDATE restock_requests SET status = 'Restocked' WHERE id = :id");
    $stmt1->execute([':id' => $req_id]);

    // 3. CRITICAL FIX: Update the actual Medicine to be 'In Stock' (status 1)
    $stmt2 = $pdo->prepare("UPDATE medicines SET stock_status = 1 WHERE id = :med_id");
    $stmt2->execute([':med_id' => $med_id]);

    header("Location: admin.php?view=requests&updated=true");
    exit;
}

    // ACTION: DELETE RESTOCK REQUEST
    if (isset($_POST['action']) && $_POST['action'] == 'delete_request') {
        $req_id = $_POST['request_id'];
        $stmt = $pdo->prepare("DELETE FROM restock_requests WHERE id = :id");
        $stmt->execute([':id' => $req_id]);
        header("Location: admin.php?view=requests&deleted=true");
        exit;
    }
}

// Determine which view to show
$view = isset($_GET['view']) ? $_GET['view'] : 'orders';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - PharmaStock</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #edf2f7;
            display: flex;
        }

        .admin-sidebar {
            background: #1a202c;
            color: white;
            width: 250px;
            min-height: 100vh;
            padding-top: 20px;
            position: fixed;
        }

        .admin-sidebar h2 {
            margin-left: 25px;
            margin-bottom: 30px;
            font-size: 24px;
        }

        .admin-sidebar a {
            display: block;
            padding: 15px 25px;
            color: #a0aec0;
            text-decoration: none;
            font-weight: bold;
            border-left: 4px solid transparent;
            transition: 0.3s;
        }

        .admin-sidebar a:hover {
            background: #2d3748;
            color: white;
        }

        .admin-active {
            border-left: 4px solid #48bb78 !important;
            background: #2d3748;
            color: white !important;
        }

        .admin-content {
            margin-left: 250px;
            padding: 40px;
            width: calc(100% - 250px);
            box-sizing: border-box;
        }

        .dashboard-container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        h1 {
            color: #2d3748;
            margin-top: 0;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background-color: #f8f9fa;
            color: #4a5568;
            font-weight: bold;
        }

        tr:hover {
            background-color: #f1f5f9;
        }

        .badge-online {
            background: #c6f6d5;
            color: #22543d;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .badge-cash {
            background: #feebc8;
            color: #7b341e;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .badge-instock {
            background: #c6f6d5;
            color: #22543d;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-outstock {
            background: #fed7d7;
            color: #9b2c2c;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        label {
            font-weight: bold;
            color: #4a5568;
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e0;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background-color: #38a169;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 25px;
            transition: 0.3s;
        }

        .submit-btn:hover {
            background-color: #2f855a;
        }

        .btn-toggle {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            font-size: 12px;
            color: white;
            transition: 0.2s;
        }

        .btn-toggle:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>

    <div class="admin-sidebar">
        <h2><span>➕</span> <span style="color: #48bb78;">Admin</span><span style="color: #00BFFF;">Panel</span></h2>

        <a href="admin.php?view=orders" class="<?= ($view == 'orders') ? 'admin-active' : '' ?>">📦 Customer Orders</a>
        <a href="admin.php?view=requests" class="<?= ($view == 'requests') ? 'admin-active' : '' ?>">🔄 View Requests</a>
        <a href="admin.php?view=messages" class="<?= ($view == 'messages') ? 'admin-active' : '' ?>">📩 Customer Messages</a>

        <div style="margin: 20px 0; border-bottom: 1px solid #2d3748;"></div>

        <a href="admin.php?view=inventory" class="<?= ($view == 'inventory') ? 'admin-active' : '' ?>">💊 Manage Inventory</a>
        <a href="admin.php?view=add_medicine" class="<?= ($view == 'add_medicine') ? 'admin-active' : '' ?>">➕ Add Medicine</a>

        <div style="margin: 20px 0; border-bottom: 1px solid #2d3748;"></div>

        <a href="../index.php" target="_blank" style="color: #63b3ed;">🌐 View Live Store ↗</a>
    </div>

    <div class="admin-content">

        <?php if ($view === 'orders'): ?>
            <?php
            $stmt = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC");
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="dashboard-container">
                <h1>Customer Orders</h1>
                <table>
                    <thead>
                        <tr>
                            <th>Order Ref</th>
                            <th>Date</th>
                            <th>Customer Name</th>
                            <th>Payment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($orders) > 0): foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong>#MED-<?= str_pad($order['id'], 5, "0", STR_PAD_LEFT) ?></strong></td>
                                    <td><?= date('d M Y, H:i', strtotime($order['order_date'])) ?></td>
                                    <td><?= htmlspecialchars($order['customer_name']) ?> <br><small>(<?= htmlspecialchars($order['age']) ?>y, <?= htmlspecialchars($order['gender']) ?>)</small></td>
                                    <td>
                                        <?php if (isset($order['payment_type']) && $order['payment_type'] === 'Online'): ?>
                                            <span class="badge-online">Online (QR)</span>
                                        <?php else: ?>
                                            <span class="badge-cash">Cash</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="view_order.php?id=<?= $order['id'] ?>" class="btn-toggle" style="background: #3182ce; text-decoration: none; display: inline-block;">
                                            <i class="fa-solid fa-eye"></i> View Details
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #718096; padding: 30px;">No orders have been placed yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($view === 'requests'): ?>
            <?php
            $stmt = $pdo->query("SELECT r.*, m.name AS medicine_name FROM restock_requests r LEFT JOIN medicines m ON r.medicine_id = m.id ORDER BY r.request_date DESC");
            $requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="dashboard-container">
                <h1>Customer Restock Requests</h1>

                <?php if (isset($_GET['updated'])): ?>
                    <div style="background: #c6f6d5; color: #22543d; padding: 10px; border-radius: 4px; margin-bottom: 15px;">✅ Request marked as Restocked!</div>
                <?php endif; ?>

                <?php if (isset($_GET['deleted'])): ?>
                    <div style="background: #fed7d7; color: #9b2c2c; padding: 10px; border-radius: 4px; margin-bottom: 15px;">🗑️ Request successfully removed.</div>
                <?php endif; ?>

                <table>
                    <thead>
                        <tr>
                            <th>Date Requested</th>
                            <th>Customer Info</th>
                            <th>Requested Medicine</th>
                            <th>Status</th>
                            <th>Admin Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($requests) > 0): foreach ($requests as $req): ?>
                                <tr>
                                    <td style="color: #718096; font-size: 14px;"><?= date('d M Y, h:i A', strtotime($req['request_date'])) ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($req['customer_name']) ?></strong><br>
                                        <span style="display: inline-block; color: #4a5568; margin-top: 5px;">📞 <?= htmlspecialchars($req['mobile']) ?></span>
                                    </td>
                                    <td style="color: #c53030; font-weight: bold;"><?= htmlspecialchars($req['medicine_name']) ?></td>
                                    <td>
                                        <?php if (isset($req['status']) && $req['status'] === 'Restocked'): ?>
                                            <span class="badge-instock">Restocked</span>
                                        <?php else: ?>
                                            <span class="badge-outstock">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 8px; align-items: center;">
                                            <?php if (!isset($req['status']) || $req['status'] !== 'Restocked'): ?>
                                                <form method="POST" action="admin.php?view=requests" style="margin: 0;">
                                                    <input type="hidden" name="action" value="mark_restocked">
                                                    <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                                    <button type="submit" class="btn-toggle" style="background: #3182ce;">Mark Restocked</button>
                                                </form>
                                            <?php else: ?>
                                                <?php
                                                $message_text = "Hello " . htmlspecialchars($req['customer_name']) . "! Good news from PharmaStock: The medicine you requested (" . htmlspecialchars($req['medicine_name']) . ") is now back in stock. You can visit our website to place your order now!";
                                                $encoded_message = rawurlencode($message_text);
                                                $wa_link = "https://wa.me/91" . $req['mobile'] . "?text=" . $encoded_message;
                                                ?>
                                                <a href="<?= $wa_link ?>" target="_blank" style="background: #25D366; color: white; padding: 8px 12px; border-radius: 4px; text-decoration: none; font-weight: bold; font-size: 12px; display: inline-block;">
                                                    <i class="fa-brands fa-whatsapp"></i> Notify
                                                </a>
                                                <form method="POST" action="admin.php?view=requests" style="margin: 0;" onsubmit="return confirm('Are you sure you want to remove this resolved request?');">
                                                    <input type="hidden" name="action" value="delete_request">
                                                    <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                                    <button type="submit" class="btn-toggle" style="background: #e53e3e; padding: 8px 10px;" title="Delete Request">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach;
                        else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #718096; padding: 40px;">No restock requests at this time. All good!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($view === 'add_medicine'): ?>
            <div class="dashboard-container" style="max-width: 700px;">
                <h1>Add New Medicine</h1>
                <?= $message ?>
                <form action="admin.php?view=add_medicine" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="add_medicine">
                    <label>Medicine Name:</label>
                    <input type="text" name="name" required placeholder="e.g., Crocin Advance">
                    <div style="display: flex; gap: 20px;">
                        <div style="flex: 1;"><label>Category:</label><select name="category" required>
                                <option value="Tablet">Tablet</option>
                                <option value="Syrup">Syrup</option>
                                <option value="Capsule">Capsule</option>
                                <option value="Injection">Injection</option>
                                <option value="First Aid">First Aid</option>
                            </select></div>
                        <div style="flex: 1;"><label>Price (₹):</label><input type="number" step="0.01" name="price" required placeholder="e.g., 50.00"></div>
                    </div>
                    <div style="display: flex; gap: 20px;">
                        <div style="flex: 1;"><label>Medicine Photo:</label><input type="file" name="medicine_image" accept="image/*" required style="padding: 9px; border: 1px solid #cbd5e0; width: 100%; border-radius: 4px;"></div>
                        <div style="flex: 1;"><label>Stock Status:</label><select name="stock_status" required>
                                <option value="1">✅ In Stock</option>
                                <option value="0">❌ Out of Stock</option>
                            </select></div>
                    </div>
                    <label>Short Summary (For the storefront cards):</label>
                    <input type="text" name="short_use" required placeholder="e.g., Fast pain relief (Max 5 words)">
                    <label>Detailed History & Uses (Full description):</label>
                    <textarea name="detailed_history" rows="5" required placeholder="Enter the long medical description here..."></textarea>
                    <button type="submit" class="submit-btn">Save Medicine</button>
                </form>
            </div>

        <?php elseif ($view === 'inventory'): ?>
            <?php
            $stmt = $pdo->query("SELECT * FROM medicines ORDER BY id DESC");
            $medicines = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="dashboard-container">
                <h1>Manage Inventory</h1>
                <?php if (isset($_GET['updated'])): ?>
                    <div style="background: #c6f6d5; color: #22543d; padding: 10px; border-radius: 4px; margin-bottom: 15px;">✅ Stock status updated successfully!</div>
                <?php endif; ?>
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Medicine Name</th>
                            <th>Price</th>
                            <th>Current Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($medicines as $med): ?>
                            <tr>
                                <td><img src="../<?= htmlspecialchars($med['image_url']) ?>" style="width: 50px; height: 50px; object-fit: contain; border-radius: 4px;"></td>
                                <td><strong><?= htmlspecialchars($med['name']) ?></strong></td>
                                <td>₹<?= number_format($med['price'], 2) ?></td>
                                <td><?= ($med['stock_status'] == 1) ? '<span class="badge-instock">In Stock</span>' : '<span class="badge-outstock">Out of Stock</span>' ?></td>
                                <td>
                                    <form method="POST" action="admin.php?view=inventory" style="margin: 0;">
                                        <input type="hidden" name="action" value="toggle_stock">
                                        <input type="hidden" name="medicine_id" value="<?= $med['id'] ?>">
                                        <?php if ($med['stock_status'] == 1): ?>
                                            <input type="hidden" name="new_status" value="0">
                                            <button type="submit" class="btn-toggle" style="background: #e53e3e;">Mark Out of Stock</button>
                                        <?php else: ?>
                                            <input type="hidden" name="new_status" value="1">
                                            <button type="submit" class="btn-toggle" style="background: #38a169;">Mark In Stock</button>
                                        <?php endif; ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($view === 'messages'): ?>
            <?php
            $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
            $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="dashboard-container">
                <h1>Customer Contact Messages</h1>
                <?php if (count($messages) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th style="width: 40%;">Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $msg): ?>
                                <tr>
                                    <td style="color: #718096;"><?= date('d M Y', strtotime($msg['created_at'])) ?></td>
                                    <td><strong><?= htmlspecialchars($msg['name']) ?></strong></td>
                                    <td><a href="mailto:<?= htmlspecialchars($msg['email']) ?>" style="color: #3182ce;"><?= htmlspecialchars($msg['email']) ?></a></td>
                                    <td style="background: #f8fafc; padding: 10px; border-radius: 4px;"><?= nl2br(htmlspecialchars($msg['message'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color: #718096; text-align: center; padding: 20px;">No messages received yet.</p>
                <?php endif; ?>
            </div>

        <?php endif; ?>

    </div>
</body>

</html>