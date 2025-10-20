<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}
$error = '';
// Fetch inventory for dropdown
$items = $conn->query('SELECT id, name, quantity FROM inventory');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inventory_id = intval($_POST['inventory_id']);
    $quantity = intval($_POST['quantity']);
    // Check if enough stock
    $item = $conn->query("SELECT quantity FROM inventory WHERE id = $inventory_id")->fetch_assoc();
    if ($item && $quantity > 0 && $item['quantity'] >= $quantity) {
        $stmt = $conn->prepare('INSERT INTO sales (inventory_id, quantity) VALUES (?, ?)');
        $stmt->bind_param('ii', $inventory_id, $quantity);
        $stmt->execute();
        $stmt->close();
        // Update inventory
        $conn->query("UPDATE inventory SET quantity = quantity - $quantity WHERE id = $inventory_id");
        header('Location: index.php');
        exit();
    } else {
        $error = 'Invalid quantity or not enough stock.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Sale</title>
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
            <h2>Add Sale</h2>
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="post">
                <label>Item:</label>
                <select name="inventory_id" required>
                    <option value="">Select Item</option>
                    <?php while ($row = $items->fetch_assoc()): ?>
                        <option value="<?php echo $row['id']; ?>"> <?php echo htmlspecialchars($row['name']) . " (Stock: " . $row['quantity'] . ")"; ?> </option>
                    <?php endwhile; ?>
                </select>
                <label>Quantity:</label>
                <input type="number" name="quantity" min="1" required>
                <button type="submit">Add Sale</button>
            </form>
            <nav>
                <a href="index.php">Back to Sales</a>
            </nav>
        </div>
    </div>
</body>
</html>
