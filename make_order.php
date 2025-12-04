<?php
session_start();
include 'db_connection.php';

if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle order submission
if (isset($_POST['submit'])) {
    // Create new order
    $stmt = $con->prepare("INSERT INTO orders (customer_id, status) VALUES (?, 'pending')");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // Insert items
   foreach ($_POST['items'] as $item) {
    $quantity = (int)$item['quantity'];
    if ($quantity > 0) {
        $f_id = $item['f_id'];
        $price = $item['price'];

        $stmt = $con->prepare("INSERT INTO order_items (order_id, furniture_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $f_id, $quantity, $price);
        $stmt->execute();
        $stmt->close();
    }
}


    echo "✅ Order placed successfully!";
}

// Fetch furniture list
$furniture = mysqli_query($con, "SELECT f_id, name, price FROM furniture ORDER BY name ASC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Place Order</title>
   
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
    body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 20px; }
    h2 { text-align: center; color: #333; }
    form { width: 600px; margin: auto; background: #fff; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border-radius: 8px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    th, td { padding: 10px; text-align: center; border-bottom: 1px solid #ddd; }
    th { background-color: #007BFF; color: white; }
    input[type="number"] { width: 80px; }
    input[type="submit"] { background-color: #007BFF; color: white; border: none; padding: 10px; border-radius: 5px; cursor: pointer; }
  </style>
</head>
<body>
    <div class="top-right">
    <a href="cdas.php" class="dashboard-btn">Dashboard</a>
  </div>
  <h2>Place an Order</h2>
  <form method="POST">
    <table>
      <tr>
        <th>Furniture</th>
        <th>Price</th>
        <th>Quantity</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($furniture)) { ?>
      <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['price']; ?></td>
        <td>
          <input type="hidden" name="items[<?php echo $row['f_id']; ?>][f_id]" value="<?php echo $row['f_id']; ?>">
          <input type="hidden" name="items[<?php echo $row['f_id']; ?>][price]" value="<?php echo $row['price']; ?>">
          <input type="number" name="items[<?php echo $row['f_id']; ?>][quantity]" min="0" value="0">
        </td>
      </tr>
      <?php } ?>
    </table>
    <input type="submit" name="submit" value="Place Order">
  </form>
</body>
</html>
