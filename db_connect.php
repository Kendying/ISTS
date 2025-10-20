<?php
// db_connect.php - Database connection for Inventory & Sales Tracking System
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'inventory_sales';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>