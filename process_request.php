<?php
require_once 'includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $med_id = $_POST['medicine_id'];
    $name = trim($_POST['customer_name']);
    $mobile = trim($_POST['mobile']);

    try {
        $stmt = $pdo->prepare("INSERT INTO restock_requests (medicine_id, customer_name, mobile) VALUES (:med_id, :name, :mobile)");
        $stmt->execute([':med_id' => $med_id, ':name' => $name, ':mobile' => $mobile]);
        
        // Redirect back with success message
        header("Location: medicine_details.php?id=" . $med_id . "&requested=true");
        exit;
    } catch(PDOException $e) {
        die("Error saving request: " . $e->getMessage());
    }
}
?>