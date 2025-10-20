<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Inventory & Sales Tracking System</title>
    <link rel="stylesheet" href="includes/style.css">
</head>
<body>
    <div class="sidebar">
        <div style="padding: 20px 10px; text-align: center; font-size: 1.1em; font-weight: bold;">
            KULOG & FRIENDS SUPERMARKET INC.<br>SALES AND INVENTORY TRACKING SYSTEM
        </div>
        <nav>
            <a href="inventory/index.php">Manage Inventory</a>
            <a href="sales/index.php">Manage Sales</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
    <div class="main-content">
        <div class="card">
            <h2>Welcome to Inventory & Sales Tracking System</h2>
            <p>Use the sidebar to manage your inventory and sales records.</p>
        </div>
    </div>
</body>
</html>
