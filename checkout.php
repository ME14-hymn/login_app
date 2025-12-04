<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['user_id'];

// Create new order
mysqli_query($con, "INSERT INTO orders (customer_id, status) VALUES ($customer_id, 'pending')");
$order_id = mysqli_insert_id($con);

// Fetch cart items
$cart_items = mysqli_query($con, "SELECT furniture_id, quantity FROM cart_item WHERE customer_id = $customer_id");

while ($item = mysqli_fetch_assoc($cart_items)) {
    $f_id = $item['furniture_id'];
    $qty = $item['quantity'];

    // Get price from furniture table
    $price_result = mysqli_query($con, "SELECT price FROM furniture WHERE f_id = $f_id");
    $price_row = mysqli_fetch_assoc($price_result);
    $price = $price_row['price'];

    // Insert into order_items
    mysqli_query($con, "INSERT INTO order_items (order_id, furniture_id, quantity, price) VALUES ($order_id, $f_id, $qty, $price)");
}

// Clear cart
mysqli_query($con, "DELETE FROM cart_item WHERE customer_id = $customer_id");

echo "✅ Order placed successfully!";
?>
<style>
  .message {
    margin: 15px auto;
    padding: 12px 20px;
    border-radius: 6px;
    font-weight: bold;
    max-width: 500px;
    text-align: center;
  }
  .success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
  }
  .error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
  }
  .info {
    background-color: #d1ecf1;
    color: #0c5460;
    border: 1px solid #bee5eb;
  }
</style>
