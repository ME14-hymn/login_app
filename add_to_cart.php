<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['user_id'];
$furniture_id = $_POST['furniture_id'];
$quantity = (int)$_POST['quantity'];

if ($quantity > 0) {
    // Check if item already exists
    $check = mysqli_query($con, "SELECT quantity FROM cart_item WHERE customer_id=$customer_id AND furniture_id=$furniture_id");
    if (mysqli_num_rows($check) > 0) {
        // Update quantity
        mysqli_query($con, "UPDATE cart_item SET quantity = quantity + $quantity WHERE customer_id=$customer_id AND furniture_id=$furniture_id");
    } else {
        // Insert new item
        mysqli_query($con, "INSERT INTO cart_item (customer_id, furniture_id, quantity) VALUES ($customer_id, $furniture_id, $quantity)");
    }
}

header("Location: view_cart.php");
exit;
?>
