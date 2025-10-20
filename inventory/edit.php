<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$id = intval($_GET['id'] ?? 0);
$error = '';

if ($id) {
    $stmt = $conn->prepare('SELECT name, quantity, price FROM inventory WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($name, $quantity, $price);
    $stmt->fetch();
    $stmt->close();
} else {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);
    if ($name && $quantity >= 0 && $price >= 0) {
        $stmt = $conn->prepare('UPDATE inventory SET name=?, quantity=?, price=? WHERE id=?');
        $stmt->bind_param('sidi', $name, $quantity, $price, $id);
        $stmt->execute();
        $stmt->close();
        header('Location: index.php');
        exit();
    } else {
        $error = 'All fields are required and must be valid.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Inventory Item</title>
    <link rel="stylesheet" href="../includes/style.css">
</head>
<body>
    <div class="sidebar">
        <div style="padding: 20px 10px; text-align: center; font-size: 1.1em; font-weight: bold;">
            KULOG & FRIENDS SUPERMARKET INC.<br>SALES AND INVENTORY TRACKING SYSTEM
        </div>
        <nav>
            <a href="../inventory/index.php">Manage Inventory</a>
            <a href="../sales/index.php">Manage Sales</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="card">
            <h2>Edit Inventory Item</h2>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="post">
                <label>Name:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                <label>Quantity:</label>
                <input type="number" name="quantity" min="0" value="<?php echo $quantity; ?>" required>
                <label>Price:</label>
                <input type="number" name="price" min="0" step="0.01" value="<?php echo $price; ?>" required>
                <button type="submit">Update</button>
            </form>
            <nav>
                <a href="index.php">Back to Inventory</a>
            </nav>
        </div>
    </div>
</body>
</html>
