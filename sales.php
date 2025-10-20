<?php
// sales.php - List all sales
include 'db_connect.php';
$sql = 'SELECT sales.id, products.name, sales.quantity_sold, sales.sale_date FROM sales JOIN products ON sales.product_id = products.id';
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales</title>
</head>
<body>
    <h1>Sales</h1>
    <a href="add_sale.php">Add Sale</a>
    <table border="1" cellpadding="5">
        <tr><th>ID</th><th>Product</th><th>Quantity Sold</th><th>Date</th><th>Actions</th></tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['quantity_sold'] ?></td>
            <td><?= $row['sale_date'] ?></td>
            <td>
                <a href="delete_sale.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this sale?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="products.php">View Products</a>
</body>
</html>