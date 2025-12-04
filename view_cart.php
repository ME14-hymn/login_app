<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['user_id'];
$query = "SELECT ci.cart_item_id, f.name, f.price, ci.quantity
          FROM cart_item ci
          JOIN furniture f ON ci.furniture_id = f.f_id
          WHERE ci.customer_id = $customer_id";
$results = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Your Cart</title>
  <style>
       .top-right {
      position: absolute;
      top: 20px;
      right: 20px;
    }
    .dashboard-btn {
      background-color: #28a745; /* green */
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .dashboard-btn:hover {
      background-color: #218838; /* darker green on hover */
    }
    body { font-family: Arial; background: #f4f4f9; margin: 20px; }
    h2 { text-align: center; }
    table { width: 80%; margin: auto; border-collapse: collapse; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    th, td { padding: 12px; text-align: center; border-bottom: 1px solid #ddd; }
    th { background-color: #007BFF; color: white; }
    tr:hover { background-color: #f1f1f1; }
    .checkout { text-align: center; margin-top: 20px; }
    .checkout button { padding: 10px 20px; background: #007BFF; color: white; border: none; border-radius: 5px; cursor: pointer; }
  </style>
</head>
<body>
  <h2>Your Shopping Cart</h2>
  <div class="top-right">
    <a href="cdas.php" class="dashboard-btn">Dashboard</a>
  </div>
  <table>
    <tr>
      <th>Furniture</th>
      <th>Price</th>
      <th>Quantity</th>
      <th>Total</th>
    </tr>
    <?php
    $grand_total = 0;
    while ($row = mysqli_fetch_assoc($results)) {
      $total = $row['price'] * $row['quantity'];
      $grand_total += $total;
    ?>
    <tr>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['price']; ?></td>
      <td><?php echo $row['quantity']; ?></td>
      <td><?php echo $total; ?></td>
    </tr>
    <?php } ?>
  </table>
  <div class="checkout">
    <p><strong>Grand Total: <?php echo $grand_total; ?></strong></p>
    <form method="POST" action="checkout.php">
      <button type="submit">Checkout</button>
    </form>
  </div>
</body>
</html>
