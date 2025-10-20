<?php
// products.php - List all products
include 'db_connect.php';
$result = $conn->query('SELECT * FROM products');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>
    <h1>Products</h1>
    <a href="add_product.php">Add Product</a>
    <table border="1" cellpadding="5">
        <tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Quantity</th><th>Actions</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['description'] ?></td>
            <td><?= $row['price'] ?></td>
            <td><?= $row['quantity'] ?></td>
            <td>
                <a href="edit_product.php?id=<?= $row['id'] ?>">Edit</a> |
                <a href="delete_product.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="sales.php">View Sales</a>
</body>
</html>