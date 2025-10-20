<?php
// delete_product.php - Delete a product
include 'db_connect.php';
$id = $_GET['id'];
$conn->query("DELETE FROM products WHERE id=$id");
header('Location: products.php');
exit();
?>