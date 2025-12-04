<?php
session_start();
include 'db_connection.php';

// Ensure only logged-in admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $currentPassword = $_POST['current_password'];
    $newPassword     = $_POST['new_password'];

    $id = $_SESSION['user_id'];

    // Fetch current password hash for this admin
    $sel = mysqli_query($con, "SELECT password FROM users WHERE user_id='$id'");
    $row = mysqli_fetch_assoc($sel);

    if ($row && password_verify($currentPassword, $row['password'])) {
        // Hash new password
        $hashedNew = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update using user_id
        $update = mysqli_query($con, "UPDATE users SET password='$hashedNew' WHERE user_id='$id'");

        if ($update) {
            echo '<div class="message success">✅ Password changed successfully.</div>';
            // Optionally redirect to login
            header("Location: login.php");
            exit;
        } else {
            echo '<div class="message error">❌ Error: ' . mysqli_error($con) . '</div>';
        }
      }
    else {
        echo '<div class="message success">❌ current passwrod is incollect. </div>';
    }
  }
?>
<!DOCTYPE html>
<html>
<head>
  <title>Change Password</title>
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
      padding: 0;
    }
    .container {
      max-width: 400px;
      margin: 60px auto;
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
    input[type="password"] {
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
      .container {
        margin: 20px;
        padding: 20px;
      }
      h2 {
        font-size: 20px;
      }
    }
  </style>
</head>
<body>
  <div class="top-right">
    <a href="dash.php" class="dashboard-btn">Dashboard</a>
  </div>
  <div class="container">
    <h2>Change Password</h2>
    <form method="POST">
      <label for="current_password">Current Password:</label>
      <input type="password" id="current_password" name="current_password" required>

      <label for="new_password">New Password:</label>
      <input type="password" id="new_password" name="new_password" required>

      <input type="submit" value="Change Password" name="submit">
    </form>
  </div>
</body>
</html>

