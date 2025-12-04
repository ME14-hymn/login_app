<?php
include 'db_connection.php';

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = 'customer';

    // Hash the password securely
    $Pass = password_hash($password, PASSWORD_DEFAULT);

    // Check if username already exists
    $check = mysqli_query($con, "SELECT * FROM users WHERE username='$username'");
    $fet = mysqli_num_rows($check);

    if ($fet > 0) {
        echo "<div class='message error'>❌ Username already taken.</div>";
    } else {
        // Insert new customer
        $stmt = mysqli_query($con, "INSERT INTO users VALUES ('','$username' ,'$Pass','$role')");
    }

    if ($stmt) {
        echo "<div class='message success'>✅ Registration successful. You can now log in.</div>";
    } else {
        echo "<div class='message error'>❌ Error occurred.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Customer Registration</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #f0f4f8, #d9e4ec);
      margin: 0;
      padding: 0;
    }
    h2 {
      text-align: center;
      color: #333;
      margin-top: 40px;
    }
    form {
      background: #fff;
      max-width: 400px;
      margin: 30px auto;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    label {
      font-weight: bold;
      color: #555;
    }
    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 8px 0 20px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
      transition: border-color 0.3s ease;
    }
    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: #28a745;
      outline: none;
    }
    input[type="submit"] {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
      background-color: #28a745;
      color: white;
      transition: background-color 0.3s ease;
    }
    input[type="submit"]:hover {
      background-color: #218838;
    }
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
      background-color: #28a745;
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
      background-color: #218838;
    }
  </style>
</head>
<body>
   <div class="top-right">
    <a href="dash.php" class="dashboard-btn">Login</a>
  </div>
  <h2>Register as a Customer</h2>
  <form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br>

    <input type="submit" name="submit" value="Register">
  </form>
</body>
</html>
