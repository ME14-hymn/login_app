<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

include 'db_connection.php';

// Ensure only logged-in customers can access
if (!isset($_SESSION['user_id']) || $_SESSION['relo'] !== 'customer') {
    header("Location: login.php");
    exit;
}

// Handle logout if triggered
if (isset($_GET['logout'])) {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }

    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Customer Dashboard</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #2c3e50;
      color: #fff;
      padding: 20px;
      text-align: center;
      position: relative;
    }
    h2 {
      margin: 0;
    }
    /* Logout button styling */
    .logout-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      background-color: #28a745; /* green */
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 5px;
      text-decoration: none;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    .logout-btn:hover {
      background-color: #218838; /* darker green */
    }
    nav {
      margin: 30px auto;
      width: 300px;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
    }
    nav li {
      border-bottom: 1px solid #eee;
    }
    nav li:last-child {
      border-bottom: none;
    }
    nav a {
      display: block;
      padding: 12px 20px;
      text-decoration: none;
      color: #2c3e50;
      font-weight: bold;
      transition: background 0.3s, color 0.3s;
    }
    nav a:hover {
      background-color: #2c3e50;
      color: #fff;
    }
  </style>
  <script>
    // Reload only if this customer dashboard is restored from bfcache
    window.addEventListener('pageshow', function (event) {
      if (event.persisted && window.location.pathname.includes('cdas.php')) {
        window.location.reload();
      }
    });
  </script>
</head>
<body>
  <header>
    <h2>Welcome Customer</h2>
    <!-- Logout button -->
    <a href="cdas.php?logout=1" class="logout-btn">Logout</a>
  </header>
  <nav>
    <ul>
      <li><a href="cpass.php">Change Password</a></li>
      <li><a href="furnitureview.php">View Furniture</a></li>
      <li><a href="make_order.php">Make Order</a></li>
    </ul>
  </nav>
</body>
</html>
