<?php
include 'db_connection.php';

$id = $_GET['id'];

$stmt=mysqli_query($con, "DELETE FROM users WHERE user_id='$id' AND relo='customer'");

if ($stmt) {
    echo "✅ Customer deleted.";
    header("location:customers.php");
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$con->close();
?>
