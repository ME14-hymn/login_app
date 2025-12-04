<?php
include 'db_connection.php';

$id = $_GET['id'];

$stmt=mysqli_query($con, "DELETE FROM furniture WHERE f_id='$id'");

if ($stmt) {
    echo "✅ Customer deleted.";
    header("location:furniture_mangement.php");
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$con->close();
?>
