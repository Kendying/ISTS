<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager') {
    header('Location: ../index.php');
    exit();
}

require_once '../vendor/autoload.php'; // For mPDF

$mpdf = new \Mpdf\Mpdf();

$html = '<h2>Inventory Report</h2>';
$html .= '<table border="1" cellpadding="5" cellspacing="0"><tr><th>ID</th><th>Name</th><th>Quantity</th><th>Price</th></tr>';

$result = $conn->query('SELECT * FROM inventory');
while ($row = $result->fetch_assoc()) {
    $html .= '<tr>';
    $html .= '<td>' . $row['id'] . '</td>';
    $html .= '<td>' . htmlspecialchars($row['name']) . '</td>';
    $html .= '<td>' . $row['quantity'] . '</td>';
    $html .= '<td>' . $row['price'] . '</td>';
    $html .= '</tr>';
}
$html .= '</table>';

$mpdf->WriteHTML($html);
$mpdf->Output('inventory_report.pdf', 'D');
exit();
