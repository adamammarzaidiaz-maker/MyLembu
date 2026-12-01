<?php
require_once 'config/db.php';
requireRole('Farmer');

// Statistik KPI Utama
$availCount = $pdo->query("SELECT COUNT(*) FROM cattles WHERE status = 'Available'")->fetchColumn();
$pendingCount = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status = 'Pending'")->fetchColumn();
$paidCount = $pdo->query("SELECT COUNT(*) FROM orders WHERE payment_status = 'Paid'")->fetchColumn();
// BR-04: Verified Revenue hanya dari pesanan Completed & Paid
$verifiedRev = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE order_status = 'Completed' AND payment_status = 'Paid'")->fetchColumn();

// Data Carta 1: Jualan Bulanan (Chart.js Line Chart)
$monthlyStmt = $pdo->query("SELECT DATE_FORMAT(created_at, '%b %Y') as mth, SUM(total_amount) as total 
                            FROM orders WHERE payment_status = 'Paid' 
                            GROUP BY YEAR(created_at), MONTH(created_at) 
                            ORDER BY YEAR(created_at) ASC, MONTH(created_at) ASC LIMIT 6");
$monthlyData = $monthlyStmt->fetchAll(PDO::FETCH_ASSOC);
$monthLabels = array_column($monthlyData, 'mth');
$monthTotals = array_column($monthlyData, 'total');

// Data Carta 2: Inventori Mengikut Baka (Chart.js Doughnut Chart)
$breedStmt = $pdo->query("SELECT cat.breed_name, COUNT(c.cattle_id) as cnt 
                          FROM cattle_categories cat 
                          LEFT JOIN cattles c ON cat.category_id = c.category_id 
                          GROUP BY cat.category_id");
$breedData = $breedStmt->fetchAll(PDO::FETCH_ASSOC);
$breedLabels = array_column($breedData, 'breed_name');
$breedCounts = array_column($breedData, 'cnt');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farm Owner Dashboard — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <!-- Tajuk & Butang Export PDF -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1">Farm Owner Dashboard</h3>
            <p class="text-muted small mb-0">Manage your cattle and monitor farm sales performance.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="export_pdf.php?type=sales" class="btn btn-success btn-sm px-3 fw-semibold">📄 Export Sales PDF</a>
            <a href="export_pdf.php?type=bookings" class="btn btn-outline-success btn-sm px-3 fw-semibold">📄 Export Booking PDF</a>
        </div>
    </div>

    <!-- 4 Kad KPI Utama -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3 reveal-on-scroll">
            <div class="bg-white p-3 p-md-4 rounded-3 border h-100 feature-card">
                <span class="text-muted small fw-bold d-block mb-1">AVAILABLE CATTLE</span>
                <h3 class="fw-bold text-dark mb-0"><?= (int)$availCount ?> heads</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3 reveal-on-scroll delay-1">
            <div class="bg-white p-3 p-md-4 rounded-3 border h-100 feature-card">
                <span class="text-muted small fw-bold d-block mb-1">PENDING BOOKINGS</span>
                <h3 class="fw-bold text-warning mb-0"><?= (int)$pendingCount ?> requests</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3 reveal-on-scroll delay-2">
            <div class="bg-white p-3 p-md-4 rounded-3 border h-100 feature-card">
                <span class="text-muted small fw-bold d-block mb-1">PAID ORDERS</span>
                <h3 class="fw-bold text-primary mb-0"><?= (int)$paidCount ?> orders</h3>
            </div>
        </div>
        <div class="col-6 col-lg-3 reveal-on-scroll delay-3">
            <div class="bg-white p-3 p-md-4 rounded-3 border h-100 feature-card">
                <span class="text-muted small fw-bold d-block mb-1">VERIFIED SALES REVENUE</span>
                <h3 class="fw-bold text-success mb-0">RM <?= number_format($verifiedRev, 2) ?></h3>
            </div>
        </div>
    </div>

    <!-- 2 Graf Analitik Chart.js -->
    <div class="row g-4">
        <div class="col-lg-7 reveal-on-scroll">
            <div class="bg-white p-4 rounded-3 border h-100">
                <h6 class="fw-bold mb-3">Monthly Sales Performance (RM)</h6>
                <canvas id="salesChart" height="140"></canvas>
            </div>
        </div>
        <div class="col-lg-5 reveal-on-scroll delay-1">
            <div class="bg-white p-4 rounded-3 border h-100">
                <h6 class="fw-bold mb-3">Cattle Inventory by Breed</h6>
                <canvas id="breedChart" height="190"></canvas>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
const salesCtx = document.getElementById('salesChart').getContext('2d');
new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode(!empty($monthLabels) ? $monthLabels : ['Nov 2026']) ?>,
        datasets: [{
            label: 'Paid Sales (RM)',
            data: <?= json_encode(!empty($monthTotals) ? $monthTotals : [0]) ?>,
            borderColor: '#15803d',
            backgroundColor: 'rgba(21, 128, 61, 0.12)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.35
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});

const breedCtx = document.getElementById('breedChart').getContext('2d');
new Chart(breedCtx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($breedLabels) ?>,
        datasets: [{
            data: <?= json_encode($breedCounts) ?>,
            backgroundColor: ['#15803d', '#22c55e', '#86efac', '#0f766e']
        }]
    },
    options: { responsive: true }
});
</script>
</body>
</html>