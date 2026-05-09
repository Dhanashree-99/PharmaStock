<?php
session_start();

// 1. Check if an ID was actually sent
if (isset($_GET['id'])) {
    $id_to_remove = $_GET['id'];

    // 2. Look through the cart array
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            // 3. If we find the ID, "unset" (delete) that specific key
            if ($item['id'] == $id_to_remove) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        
        // 4. Re-index the array (important to keep the list clean)
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}

// 5. Send the user back to the cart page
header("Location: cart.php");
exit;