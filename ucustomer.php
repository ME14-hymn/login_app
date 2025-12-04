<?php
include 'db_connection.php';

$id = $_GET['id'];
$result = mysqli_query($con, "SELECT username, relo FROM users WHERE user_id=$id AND relo='customer'");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['submit'])){
    $newUsername = $_POST['username'];
    $newRole     = $_POST['role'];

    $stmt=mysqli_query($con, "UPDATE users SET username='$newUsername', relo='$newRole' WHERE user_id=$id");
    

    if($stmt) {
       
        header("location:customers.php");
    } else {
        echo "❌ Error: " . $stmt->error;
    }

   
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Update Customer</title>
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
      max-width: 400px;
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
    input[type="text"], select {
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
    <h2>Update Customer</h2>
    <form method="POST">
      <label>Username:</label>
      <input type="text" name="username" value="<?php echo $row['username']; ?>" required>

      <label>Role:</label>
      <select name="role">
        <option value="customer" <?php if ($row['relo'] === 'customer') echo 'selected'; ?>>Customer</option>
        <option value="admin" <?php if ($row['relo'] === 'admin') echo 'selected'; ?>>Admin</option>
      </select>

      <input type="submit" value="Update" name="submit">
    </form>
  </div>
</body>
</html>
