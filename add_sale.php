<?php
// add_sale.php - Add a new sale
include 'db_connect.php';
$products = $conn->query('SELECT id, name FROM products');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $qty_sold = $_POST['quantity_sold'];
    $stmt = $conn->prepare('INSERT INTO sales (product_id, quantity_sold) VALUES (?, ?)');
    $stmt->bind_param('ii', $product_id, $qty_sold);
    $stmt->execute();
    // Update product quantity
    $conn->query("UPDATE products SET quantity = quantity - $qty_sold WHERE id = $product_id");
    header('Location: sales.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Add Sale</title></head>
<body>
<h1>Add Sale</h1>
<form method="post">
    Product: <select name="product_id" required>
        <?php while($row = $products->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>"><?= $row['name'] ?></option>
        <?php endwhile; ?>
    </select><br>
    Quantity Sold: <input type="number" name="quantity_sold" required><br>
    <input type="submit" value="Add Sale">
</form>
<a href="sales.php">Back to Sales</a>
</body>
</html>