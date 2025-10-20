<?php
require_once 'includes/db.php';

$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
$stmt->bind_param('ss', $username, $password);
if ($stmt->execute()) {
    echo 'User created!';
} else {
    echo 'Error: ' . $stmt->error;
}
$stmt->close();
?>
