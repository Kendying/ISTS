<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

// Only admin can delete
if (isset($_GET['delete']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM sales WHERE id = $id");
    header('Location: index.php');
    exit();
}

// Fetch sales with inventory name
$result = $conn->query('SELECT sales.id, inventory.name, sales.quantity, sales.sale_date FROM sales JOIN inventory ON sales.inventory_id = inventory.id');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales</title>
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
            <h2>Sales</h2>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <a href="add.php"><button>Add Sale</button></a>
            <?php endif; ?>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'manager'): ?>
                <a href="report_pdf.php"><button>Generate Sales Report</button></a>
            <?php endif; ?>
            <table>
                <tr><th>ID</th><th>Item</th><th>Quantity</th><th>Date</th><?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') echo '<th>Actions</th>'; ?></tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td><?php echo $row['sale_date']; ?></td>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this sale?');">Delete</a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
