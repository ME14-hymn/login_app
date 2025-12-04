<?php
session_start();
include 'db_connection.php';

// Only allow admins
if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['selected_orders'])) {
    $selectedOrders = $_POST['selected_orders'];

    foreach ($selectedOrders as $orderId) {
        $orderId = intval($orderId);

        // Update status to 'processed'
        $stmt = $con->prepare("UPDATE orders SET status='processed' WHERE order_id=?");
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $stmt->close();
    }

    // Redirect back with success message
    header("Location: viwe_order.php?msg=processed");
    exit;
} else {
    header("Location: viwe_order.php?msg=processed");
}
?>
