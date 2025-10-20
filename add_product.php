<?php
// add_product.php - Add a new product
include 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];
    $stmt = $conn->prepare('INSERT INTO products (name, description, price, quantity) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssdi', $name, $desc, $price, $qty);
    $stmt->execute();
    header('Location: products.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Product</title></head>
<body>
<h1>Add Product</h1>
<form method="post">
    Name: <input type="text" name="name" required><br>
    Description: <input type="text" name="description"><br>
    Price: <input type="number" step="0.01" name="price" required><br>
    Quantity: <input type="number" name="quantity" required><br>
    <input type="submit" value="Add Product">
</form>
<a href="products.php">Back to Products</a>
</body>
</html>