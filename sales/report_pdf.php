<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'manager') {
    header('Location: ../index.php');
    exit();
}

require_once '../vendor/autoload.php'; // For mPDF

$mpdf = new \Mpdf\Mpdf();

$html = '<h2>Sales Report</h2>';
$html .= '<table border="1" cellpadding="5" cellspacing="0"><tr><th>ID</th><th>Item</th><th>Quantity</th><th>Date</th></tr>';

$result = $conn->query('SELECT sales.id, inventory.name, sales.quantity, sales.sale_date FROM sales JOIN inventory ON sales.inventory_id = inventory.id');
while ($row = $result->fetch_assoc()) {
    $html .= '<tr>';
    $html .= '<td>' . $row['id'] . '</td>';
    $html .= '<td>' . htmlspecialchars($row['name']) . '</td>';
    $html .= '<td>' . $row['quantity'] . '</td>';
    $html .= '<td>' . $row['sale_date'] . '</td>';
    $html .= '</tr>';
}
$html .= '</table>';

$mpdf->WriteHTML($html);
$mpdf->Output('sales_report.pdf', 'D');
exit();
