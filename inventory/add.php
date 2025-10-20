<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);
    if ($name && $quantity >= 0 && $price >= 0) {
        $stmt = $conn->prepare('INSERT INTO inventory (name, quantity, price) VALUES (?, ?, ?)');
        $stmt->bind_param('sid', $name, $quantity, $price);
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
    <title>Add Inventory Item</title>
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
            <h2>Add Inventory Item</h2>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="post">
                <label>Name:</label>
                <input type="text" name="name" required>
                <label>Quantity:</label>
                <input type="number" name="quantity" min="0" required>
                <label>Price:</label>
                <input type="number" name="price" min="0" step="0.01" required>
                <button type="submit">Add</button>
            </form>
            <nav>
                <a href="index.php">Back to Inventory</a>
            </nav>
        </div>
    </div>
</body>
</html>
