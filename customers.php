<?php
// register.php
include 'db_connection.php'; // your database connection file

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role     = $_POST['role']; // either 'customer' or 'admin'

    // Hash the password securely
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert user into database (NULL for auto_increment id)
    $stmt = mysqli_query($con, "INSERT INTO users (user_id, username, password, relo) 
                                VALUES (NULL, '$username', '$hashedPassword', '$role')");
    if ($stmt) {
        echo "✅ Inserted successfully<br>";
    } else {
        echo "❌ Error: " . mysqli_error($con) . "<br>";
    }
}

// Fetch all customers
$customers = mysqli_query($con, "SELECT user_id, username, relo FROM users WHERE relo='customer'");
?>

<!D<!DOCTYPE html>
<html>
<head>
  <title>User Management</title>
  <style>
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
    table {
      width: 90%;
      margin: auto;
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
    @media (max-width: 600px) {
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
  </style>
</head>
<body>
   <div class="top-right">
    <a href="dash.php" class="dashboard-btn">Dashboard</a>
  </div>
  <h2>Customer List</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Role</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($customers)) { ?>
      <tr>
        <td data-label="ID"><?php echo $row['user_id']; ?></td>
        <td data-label="Username"><?php echo $row['username']; ?></td>
        <td data-label="Role"><?php echo $row['relo']; ?></td>
        <td data-label="Actions">
          <a href="ucustomer.php?id=<?php echo $row['user_id']; ?>">Update</a> |
          <a href="dcustomer.php?id=<?php echo $row['user_id']; ?>">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</body>
</html>
