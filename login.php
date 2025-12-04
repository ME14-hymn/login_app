<?PHP
session_start();
include 'db_connection.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>LOGIN</title>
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
    .container {
      width: 100%;
      max-width: 400px;
      background: #fff;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.1);
      text-align: center;
    }
    h2 {
      color: #333;
      margin-bottom: 20px;
    }
    label {
      display: block;
      text-align: left;
      margin-bottom: 8px;
      color: #555;
      font-weight: bold;
    }
    input[type="text"], input[type="password"] {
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
    .register-btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #28a745;
      color: white;
      border-radius: 5px;
      text-decoration: none;
      font-size: 14px;
      cursor: pointer;
    }
    .register-btn:hover {
      background-color: #218838;
    }

    /* ✅ Modal styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 999;
      left: 0; top: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
    }
    .modal-content {
      background: #fff;
      padding: 20px 30px;
      border-radius: 8px;
      text-align: center;
      max-width: 400px;
      box-shadow: 0 2px 12px rgba(0,0,0,0.2);
    }
    .modal-content.success { border-left: 6px solid #28a745; }
    .modal-content.error { border-left: 6px solid #dc3545; }
    .modal-content.info { border-left: 6px solid #17a2b8; }
    .modal-content h3 { margin: 0 0 10px; }
    .close-btn {
      margin-top: 15px;
      padding: 8px 16px;
      background: #007BFF;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .close-btn:hover { background: #0056b3; }
  </style>
</head>
<body>
  <div class="container">
    <h2>LOGIN</h2>
    <form action="" method="POST">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>

      <label for="confirm_password">Confirm Password:</label>
      <input type="password" id="confirm_password" name="confirm_password" required>

      <input type="submit" value="Login" name="submit">
    </form>

    <a href="cus.php" class="register-btn">Register as Customer</a>
  </div>

  <!-- ✅ Modal structure -->
  <div id="messageModal" class="modal">
    <div id="modalContent" class="modal-content">
      <h3 id="modalTitle"></h3>
      <p id="modalBody"></p>
      <button class="close-btn" onclick="closeModal()">OK</button>
    </div>
  </div>

  <script>
    function showMessage(type, title, body) {
      const modal = document.getElementById('messageModal');
      const content = document.getElementById('modalContent');
      document.getElementById('modalTitle').innerText = title;
      document.getElementById('modalBody').innerText = body;

      content.className = 'modal-content ' + type;
      modal.style.display = 'flex';
    }
    function closeModal() {
      document.getElementById('messageModal').style.display = 'none';
    }
  </script>
</body>
</html>

<?PHP
if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        echo "<script>showMessage('error','Password Error','Passwords do not match.');</script>";
    } else {
        $ad = mysqli_query($con, "SELECT * FROM users WHERE username='$username'");
        $fetch = mysqli_fetch_assoc($ad);

        if ($fetch && password_verify($password, $fetch['password'])) {
            $_SESSION['user_id'] = $fetch['user_id'];
            $_SESSION['relo'] = $fetch['relo'];
            $_SESSION['username'] = $fetch['username'];

            if ($fetch['relo'] === 'admin') {
                header("Location: dash.php");
                exit;
            } elseif ($fetch['relo'] === 'customer') {
                header("Location: cdas.php");
                exit;
            }
        } else {
            echo "<script>showMessage('error','Login Failed','Invalid username or password.');</script>";
        }
    }
}
?>
