<?php
session_start();
include 'db_connection.php';

// Ensure only logged-in admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Handle registration
if (isset($_POST['submit'])) {
    $name       = trim($_POST['name']);
    $category   = trim($_POST['category']);
    $price      = $_POST['price'];
    $quantity   = $_POST['s_quqntity'];

    $stmt = mysqli_query($con, "INSERT INTO furniture values('','$name','$category','$price','$quantity')");
                          
   

    if ($stmt) {
        echo "✅ Furniture added successfully.<br>";
    } else {
        echo "❌ Error: " . $stmt->error . "<br>";
    }
}



$result = mysqli_query($con, "SELECT * FROM furniture");

?>
<!DOCTYPE html>
<html>
<head>
  <title>Furniture Management</title>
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
      margin: 0;
      padding: 20px;
    }
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }
    .form-container {
      max-width: 500px;
      margin: 20px auto;
      background: #fff;
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    label {
      display: block;
      margin-bottom: 8px;
      color: #555;
      font-weight: bold;
    }
    input[type="text"], input[type="number"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }
    input[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 16px;
    }
    input[type="submit"]:hover {
      background-color: #0056b3;
    }
    table {
      width: 95%;
      margin: 30px auto;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      border-radius: 6px;
      overflow: hidden;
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
    a {
      text-decoration: none;
      color: #007BFF;
      font-weight: bold;
    }
    a:hover {
      color: #0056b3;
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

  <h2>Register New Furniture</h2>
   <div class="top-right">
    <a href="dash.php" class="dashboard-btn">Dashboard</a>
  </div>
  <div class="form-container">
    <form method="POST">
      <label>Name:</label>
      <input type="text" name="name" required>

      <label>Category:</label>
      <input type="text" name="category">

      <label>Price:</label>
      <input type="number" step="0.01" name="price" required>

      <label>Stock Quantity:</label>
      <input type="number" name="s_quqntity" required>

      <input type="submit" value="Register Furniture" name="submit">
    </form>
  </div>

  <h2>Furniture Inventory</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock Quantity</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td data-label="ID"><?php echo $row['f_id']; ?></td>
        <td data-label="Name"><?php echo $row['name']; ?></td>
        <td data-label="Category"><?php echo $row['category']; ?></td>
        <td data-label="Price"><?php echo $row['price']; ?></td>
        <td data-label="Stock Quantity"><?php echo $row['s_quqntity']; ?></td>
        <td data-label="Actions">
          <a href="ufurniture.php?id=<?php echo $row['f_id']; ?>">Update</a> | 
          <a href="dfuniture.php?id=<?php echo $row['f_id']; ?>" 
             onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</body>
</html>
