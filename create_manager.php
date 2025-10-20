<?php
require_once 'includes/db.php';

$username = 'manager';
$password = password_hash('manager123', PASSWORD_DEFAULT);
$role = 'manager';

$stmt = $conn->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $username, $password, $role);
if ($stmt->execute()) {
    echo 'Manager account created!';
} else {
    echo 'Error: ' . $stmt->error;
}
$stmt->close();
?>
