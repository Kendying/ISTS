<?php
// delete_sale.php - Delete a sale
include 'db_connect.php';
$id = $_GET['id'];
$conn->query("DELETE FROM sales WHERE id=$id");
header('Location: sales.php');
exit();
?>