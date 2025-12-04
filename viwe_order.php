<?php
session_start();
include 'db_connection.php';

// Only allow admins
if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch all orders with customer info
$query = "
SELECT o.order_id, u.username AS customer, o.order_date, o.status
FROM orders o
JOIN users u ON o.customer_id = u.user_id
ORDER BY o.order_date DESC
";

$result = mysqli_query($con, $query);
?>
<!DOCTYPE html>
<html>
<head>
  <title>View Orders</title>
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
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      margin: 0;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }
    form {
      max-width: 900px;
      margin: auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    th, td {
      padding: 12px 15px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }
    th {
      background-color: #007BFF;
      color: white;
    }
    tr:hover {
      background-color: #f1f1f1;
    }
    input[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }
    input[type="submit"]:hover {
      background-color: #218838;
    }
    /* Responsive tweaks */
    @media (max-width: 700px) {
      table, thead, tbody, th, td, tr {
        display: block;
      }
      tr {
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        padding: 10px;
        background: #fff;
      }
      td {
        text-align: left;
        border: none;
        padding: 8px;
      }
      th {
        display: none; /* hide table headers on small screens */
      }
      td:before {
        content: attr(data-label);
        font-weight: bold;
        display: block;
        margin-bottom: 5px;
        color: #555;
      }
    }
  </style>
</head>
<body>
  <h2>Incoming Orders</h2>
    <div class="top-right">
    <a href="dash.php" class="dashboard-btn">Dashboard</a>
  </div>
  <form method="POST" action="process.php">
    <table>
      <thead>
        <tr>
          <th>Select</th>
          <th>Order ID</th>
          <th>Customer</th>
          <th>Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td data-label="Select"><input type="checkbox" name="selected_orders[]" value="<?php echo $row['order_id']; ?>"></td>
          <td data-label="Order ID"><?php echo $row['order_id']; ?></td>
          <td data-label="Customer"><?php echo $row['customer']; ?></td>
          <td data-label="Date"><?php echo $row['order_date']; ?></td>
          <td data-label="Status"><?php echo $row['status']; ?></td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
    <input type="submit" value="Process Selected Orders">
  </form>
</body>
</html>
