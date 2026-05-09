<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Default quantity to 1 (since your form just adds one at a time)
    // Grab the quantity they typed, or default to 1 just in case
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    // Security check: Don't let them order negative items!
    if ($quantity < 1) {
        $quantity = 1;
    }
    $medicine_id = $_POST['medicine_id'];

    // ==========================================
    // 1. FAST LANE: Did they click "Buy Now"?
    // ==========================================
    if (isset($_POST['action']) && $_POST['action'] === 'buy') {

        // Save to the isolated Fast Lane session!
        $_SESSION['buy_now_item'] = [
            'id' => $medicine_id,
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'image' => $_POST['image'],
            'quantity' => $quantity
        ];

        // Send them straight to checkout in "Buy Now" mode!
        header("Location: checkout.php?mode=buynow");
        exit;
    }

    // ==========================================
    // 2. NORMAL CART: Did they click "Add to Cart"?
    // ==========================================
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;

    // Check if item is already in the cart. If so, just add 1 to the quantity!
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $medicine_id) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }

    // If it's not in the cart yet, add it as a brand new row
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $medicine_id,
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'image' => $_POST['image'],
            'quantity' => $quantity
        ];
    }

    // Redirect back to the details page to show that nice green success message!
    header("Location: medicine_details.php?id=" . $medicine_id . "&added=true");
    exit;
}
