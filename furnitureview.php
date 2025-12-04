<?php
session_start();
include 'db_connection.php';

// Only allow logged-in customers
if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'customer') {
    header("Location: login.php");
    exit;
}

$results = [];
$keyword = '';

if (isset($_POST['search'])) {
    $keyword = trim($_POST['keyword']);
    $query = "SELECT f_id, name, category, price, s_quqntity FROM furniture 
              WHERE name LIKE '%$keyword%' OR category LIKE '%$keyword%' 
              ORDER BY name ASC";
} else {
    $query = "SELECT f_id, name, category, price, s_quqntity FROM furniture ORDER BY name ASC";
}

$results = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Furniture Browser</title>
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
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      margin: 20px;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    form {
      text-align: center;
      margin-bottom: 30px;
    }
    input[type="text"] {
      padding: 8px;
      width: 300px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    input[type="submit"] {
      padding: 8px 16px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    table {
      width: 80%;
      margin: auto;
      border-collapse: collapse;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      background: #fff;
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
  </style>
</head>
<body>
      <div class="top-right">
    <a href="cdas.php" class="dashboard-btn">Dashboard</a>
  </div>
  <h2>Browse Furniture</h2>
  <form method="POST">
    <input type="text" name="keyword" placeholder="Search by name or category..." value="<?php echo htmlspecialchars($keyword); ?>">
    <input type="submit" name="search" value="Search">
  </form>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Category</th>
      <th>Price</th>
      <th>Stock</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($results)) { ?>
    <tr>
      <td><?php echo $row['f_id']; ?></td>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['category']; ?></td>
      <td><?php echo $row['price']; ?></td>
      <td><?php echo $row['s_quqntity']; ?></td>

       <td>
    <form method="POST" action="add_to_cart.php">
      <input type="hidden" name="furniture_id" value="<?php echo $row['f_id']; ?>">
      <input type="number" name="quantity" min="1" value="1" required>
      <input type="submit" value="Add to Cart">
    </form>
  </td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>
