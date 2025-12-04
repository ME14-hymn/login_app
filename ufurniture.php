<?php
session_start();
include 'db_connection.php';

// Only allow admins
if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get ID from URL
if (!isset($_GET['id'])) {
    echo "❌ No furniture ID provided.";
    exit;
}

$id = intval($_GET['id']);

// Handle update submission
if (isset($_POST['update'])) {
    $name      = trim($_POST['name']);
    $category  = trim($_POST['category']);
    $price     = $_POST['price'];
    $quantity  = $_POST['s_quqntity'];

    $stmt =mysqli_query($con, "UPDATE furniture SET name='$name', category='$category', price='$price', s_quqntity='$quantity' WHERE f_id='$id'");
   

    if ($stmt) {
        echo "✅ Furniture updated successfully.";
        header("Location: furniture_mangement.php");
        exit;
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
}

// Fetch current data
$result = mysqli_query($con, "SELECT * FROM furniture WHERE f_id = $id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Furniture</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .form-container {
      width: 100%;
      max-width: 450px;
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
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
      margin-bottom: 20px;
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
    /* Responsive tweaks */
    @media (max-width: 500px) {
      .form-container {
        margin: 20px;
        padding: 20px;
      }
      h2 {
        font-size: 20px;
      }
      input[type="submit"] {
        font-size: 14px;
        padding: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Update Furniture Item</h2>
    <form method="POST">
      <label>Name:</label>
      <input type="text" name="name" value="<?php echo $row['name']; ?>" required>

      <label>Category:</label>
      <input type="text" name="category" value="<?php echo $row['category']; ?>">

      <label>Price:</label>
      <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" required>

      <label>Stock Quantity:</label>
      <input type="number" name="s_quqntity" value="<?php echo $row['s_quqntity']; ?>" required>

      <input type="submit" name="update" value="Update Furniture">
    </form>
  </div>
</body>
</html>

