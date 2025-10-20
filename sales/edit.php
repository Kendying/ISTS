<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

$id = intval($_GET['id'] ?? 0);
$error = '';

if ($id) {
    $stmt = $conn->prepare('SELECT inventory_id, quantity FROM sales WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($inventory_id, $quantity);
    $stmt->fetch();
    $stmt->close();
    // Fetch inventory for dropdown
    $items = $conn->query('SELECT id, name FROM inventory');
    } else {
        header('Location: index.php');
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $new_inventory_id = intval($_POST['inventory_id']);
        $new_quantity = intval($_POST['quantity']);
        if ($new_inventory_id && $new_quantity > 0) {
            $stmt = $conn->prepare('UPDATE sales SET inventory_id=?, quantity=? WHERE id=?');
            $stmt->bind_param('iii', $new_inventory_id, $new_quantity, $id);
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
        <title>Edit Sale</title>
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
                <h2>Edit Sale</h2>
                <?php if ($error): ?>
                    <div class="error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="post">
                    <label>Item:</label>
                    <select name="inventory_id" required>
                        <?php while ($row = $items->fetch_assoc()): ?>
                            <option value="<?php echo $row['id']; ?>" <?php if ($row['id'] == $inventory_id) echo 'selected'; ?>> <?php echo htmlspecialchars($row['name']); ?> </option>
                        <?php endwhile; ?>
                    </select>
                    <label>Quantity:</label>
                    <input type="number" name="quantity" min="1" value="<?php echo $quantity; ?>" required>
                    <button type="submit">Update Sale</button>
                </form>
                <nav>
                    <a href="index.php">Back to Sales</a>
                </nav>
            </div>
        </div>
    </body>
    </html>
