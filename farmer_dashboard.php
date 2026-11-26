<?php
require_once 'config/db.php';
requireRole('Farmer');

// Pengiraan Hasil Jualan Sah (BR-04: Order Status = Completed & Payment Status = Paid)
$revenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE order_status='Completed' AND payment_status='Paid'")->fetchColumn();
$avail = $pdo->query("SELECT COUNT(*) FROM cattles WHERE status='Available'")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status='Pending'")->fetchColumn();
$paidOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE payment_status='Paid'")->fetchColumn();

// Data Chart.js: Taburan Baka Lembu
$breedData = $pdo->query("SELECT cat.breed_name, COUNT(c.cattle_id) as total FROM cattles c JOIN cattle_categories cat ON c.category_id = cat.category_id GROUP BY cat.breed_name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Farm Owner Dashboard — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="farmer-wrapper">
    <div class="farmer-sidebar d-flex flex-column">
        <h5 class="fw-bold mb-1">🐄 MyLembu</h5>
        <span class="badge bg-success mb-4 align-self-start">Serving Melaka Only</span>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item"><a href="farmer_dashboard.php" class="nav-link active">Dashboard</a></li>
            <li class="nav-item"><a href="farmer_cattle.php" class="nav-link">Cattle Management</a></li>
            <li class="nav-item"><a href="farmer_bookings.php" class="nav-link">Booking & Payments</a></li>
            <li class="nav-item"><a href="export_pdf.php?type=sales" class="nav-link">Reports (PDF)</a></li>
        </ul>
        <a href="logout.php" class="btn btn-outline-light btn-sm mt-3">Logout</a>
    </div>

    <div class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Farm Owner Dashboard</h4>
                <p class="text-muted small mb-0">Manage your cattle and monitor farm sales.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="export_pdf.php?type=sales" class="btn btn-success btn-sm fw-semibold">📄 Export Sales PDF</a>
                <a href="export_pdf.php?type=bookings" class="btn btn-outline-success btn-sm fw-semibold">📄 Export Booking PDF</a>
            </div>
        </div>

        <!-- 4 Kad Metrik Atas -->
        <div class="row g-3 mb-4">
            <div class="col-md-3"><div class="bg-white p-3 rounded-3 border"><span class="text-muted small fw-bold">AVAILABLE CATTLE</span><h4 class="fw-bold mt-1 mb-0"><?= $avail ?> heads</h4></div></div>
            <div class="col-md-3"><div class="bg-white p-3 rounded-3 border"><span class="text-muted small fw-bold">PENDING BOOKINGS</span><h4 class="fw-bold mt-1 mb-0 text-warning"><?= $pending ?> requests</h4></div></div>
            <div class="col-md-3"><div class="bg-white p-3 rounded-3 border"><span class="text-muted small fw-bold">PAID ORDERS</span><h4 class="fw-bold mt-1 mb-0 text-primary"><?= $paidOrders ?> orders</h4></div></div>
            <div class="col-md-3"><div class="bg-white p-3 rounded-3 border"><span class="text-muted small fw-bold">VERIFIED SALES REVENUE</span><h4 class="fw-bold mt-1 mb-0 text-success">RM <?= number_format($revenue, 2) ?></h4></div></div>
        </div>

        <!-- Graf Chart.js -->
        <div class="row g-4">
            <div class="col-md-7">
                <div class="bg-white p-4 rounded-3 border h-100">
                    <h6 class="fw-bold mb-3">Monthly Sales Performance (RM)</h6>
                    <canvas id="salesChart" height="140"></canvas>
                </div>
            </div>
            <div class="col-md-5">
                <div class="bg-white p-4 rounded-3 border h-100">
                    <h6 class="fw-bold mb-3">Cattle Inventory by Breed</h6>
                    <canvas id="breedChart" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: ['Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
        datasets: [{
            label: 'Verified Revenue (RM)',
            data: [12500, 18900, 24000, 21500, 31000, <?= $revenue ?>],
            borderColor: '#15803d',
            backgroundColor: 'rgba(21, 128, 61, 0.1)',
            fill: true,
            tension: 0.3
        }]
    }
});

new Chart(document.getElementById('breedChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($breedData, 'breed_name')) ?>,
        datasets: [{
            data: <?= json_encode(array_column($breedData, 'total')) ?>,
            backgroundColor: ['#15803d', '#22c55e', '#86efac']
        }]
    }
});
</script>
</body>
</html>