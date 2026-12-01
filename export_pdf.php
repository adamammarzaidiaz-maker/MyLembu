<?php
require_once 'config/db.php';
requireRole('Farmer');
require('fpdf/fpdf.php');

$type = $_GET['type'] ?? 'sales';

$pdf = new FPDF('L', 'mm', 'A4'); // Orientasi Landscape A4 supaya jadual kemas
$pdf->AddPage();

// Tajuk Rasmi Laporan
$pdf->SetFont('Arial', 'B', 16);
$pdf->SetTextColor(21, 128, 61); // Warna hijau rasmi MyLembu
$pdf->Cell(0, 10, 'MyLembu: Melaka Cattle Market Access & Sales Management System', 0, 1, 'C');

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', 'B', 12);
$reportTitle = ($type === 'bookings') ? 'Active & Historical Cattle Booking Summary Report' : 'Verified Cattle Sales Revenue Report';
$pdf->Cell(0, 8, $reportTitle, 0, 1, 'C');

$pdf->SetFont('Arial', 'I', 9);
$pdf->Cell(0, 6, 'Farm: MyLembu Farm, Melaka  |  Generated on: ' . date('d M Y, h:i A'), 0, 1, 'C');
$pdf->Ln(6);

// Pengepala Jadual (Table Header)
$pdf->SetFillColor(24, 78, 53);
$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 9);

$pdf->Cell(32, 9, 'Order Ref', 1, 0, 'C', true);
$pdf->Cell(30, 9, 'Date', 1, 0, 'C', true);
$pdf->Cell(50, 9, 'Buyer Name', 1, 0, 'L', true);
$pdf->Cell(48, 9, 'Cattle Tag & Breed', 1, 0, 'L', true);
$pdf->Cell(35, 9, 'Fulfillment', 1, 0, 'C', true);
$pdf->Cell(25, 9, 'Payment', 1, 0, 'C', true);
$pdf->Cell(30, 9, 'Order Status', 1, 0, 'C', true);
$pdf->Cell(27, 9, 'Amount (RM)', 1, 1, 'R', true);

// Tarik data daripada pangkalan data mengikut jenis laporan
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Arial', '', 9);

if ($type === 'bookings') {
    $sql = "SELECT o.*, u.full_name, c.tag_number, cat.breed_name 
            FROM orders o 
            JOIN users u ON o.buyer_id = u.user_id 
            JOIN order_items oi ON o.order_id = oi.order_id 
            JOIN cattles c ON oi.cattle_id = c.cattle_id 
            JOIN cattle_categories cat ON c.category_id = cat.category_id 
            ORDER BY o.created_at DESC";
} else {
    $sql = "SELECT o.*, u.full_name, c.tag_number, cat.breed_name 
            FROM orders o 
            JOIN users u ON o.buyer_id = u.user_id 
            JOIN order_items oi ON o.order_id = oi.order_id 
            JOIN cattles c ON oi.cattle_id = c.cattle_id 
            JOIN cattle_categories cat ON c.category_id = cat.category_id 
            WHERE o.payment_status = 'Paid'
            ORDER BY o.created_at DESC";
}

$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$verifiedTotal = 0;
$grandTotal = 0;

if (empty($rows)) {
    $pdf->Cell(277, 10, 'No transaction records found for this report.', 1, 1, 'C');
} else {
    foreach ($rows as $row) {
        $cattleLabel = $row['tag_number'] . ' (' . $row['breed_name'] . ')';
        $fulfillment = str_replace('_', ' ', $row['delivery_method']);
        $ordStatus = str_replace('_', ' ', $row['order_status']);

        $pdf->Cell(32, 8, $row['order_ref'], 1, 0, 'C');
        $pdf->Cell(30, 8, date('d/m/Y', strtotime($row['created_at'])), 1, 0, 'C');
        $pdf->Cell(50, 8, substr($row['full_name'], 0, 26), 1, 0, 'L');
        $pdf->Cell(48, 8, substr($cattleLabel, 0, 25), 1, 0, 'L');
        $pdf->Cell(35, 8, $fulfillment, 1, 0, 'C');
        $pdf->Cell(25, 8, $row['payment_status'], 1, 0, 'C');
        $pdf->Cell(30, 8, $ordStatus, 1, 0, 'C');
        $pdf->Cell(27, 8, number_format($row['total_amount'], 2), 1, 1, 'R');

        $grandTotal += $row['total_amount'];
        // BR-04: Verified Revenue hanya mengira pesanan Completed & Paid
        if ($row['order_status'] === 'Completed' && $row['payment_status'] === 'Paid') {
            $verifiedTotal += $row['total_amount'];
        }
    }
}

// Baris Jumlah Keseluruhan (Summary Totals)
$pdf->Ln(3);
$pdf->SetFont('Arial', 'B', 10);

if ($type === 'bookings') {
    $pdf->Cell(250, 9, 'Total Booked Value (All Listed Orders):', 1, 0, 'R');
    $pdf->Cell(27, 9, 'RM ' . number_format($grandTotal, 2), 1, 1, 'R');
}

$pdf->SetFillColor(220, 252, 231);
$pdf->Cell(250, 9, 'Total Verified Sales Revenue (Completed & Paid - BR-04):', 1, 0, 'R', true);
$pdf->Cell(27, 9, 'RM ' . number_format($verifiedTotal, 2), 1, 1, 'R', true);

// Muat turun fail PDF terus ke pelayar web
$filename = ($type === 'bookings') ? 'MyLembu_Booking_Summary_' . date('Ymd') . '.pdf' : 'MyLembu_Sales_Report_' . date('Ymd') . '.pdf';
$pdf->Output('D', $filename);
exit();
?>