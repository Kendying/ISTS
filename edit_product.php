<?php
// edit_product.php - Edit a product
include 'db_connect.php';
$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];
    $stmt = $conn->prepare('UPDATE products SET name=?, description=?, price=?, quantity=? WHERE id=?');
    $stmt->bind_param('ssdii', $name, $desc, $price, $qty, $id);
    $stmt->execute();
    header('Location: products.php');
    exit();
}
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head><title>Edit Product</title></head>
<body>
<h1>Edit Product</h1>
<form method="post">
    Name: <input type="text" name="name" value="<?= $product['name'] ?>" required><br>
    Description: <input type="text" name="description" value="<?= $product['description'] ?>"><br>
    Price: <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required><br>
    Quantity: <input type="number" name="quantity" value="<?= $product['quantity'] ?>" required><br>
    <input type="submit" value="Update Product">
</form>
<a href="products.php">Back to Products</a>
</body>
</html>