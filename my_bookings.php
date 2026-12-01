<?php
require_once 'config/db.php';
requireRole('Buyer');

$stmt = $pdo->prepare("SELECT o.*, c.tag_number, c.photo_url, cat.breed_name 
                       FROM orders o 
                       JOIN order_items oi ON o.order_id = oi.order_id 
                       JOIN cattles c ON oi.cattle_id = c.cattle_id 
                       JOIN cattle_categories cat ON c.category_id = cat.category_id 
                       WHERE o.buyer_id = ? ORDER BY o.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-mylembu sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-success d-flex align-items-center gap-2" href="index.php">
            <span>🐄 MyLembu</span>
            <span class="badge-melaka">Serving Melaka Only</span>
        </a>
        <div class="collapse navbar-collapse justify-content-center">
            <ul class="navbar-nav gap-3">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php">Browse Cattle</a></li>
                <li class="nav-item"><a class="nav-link active fw-bold text-success" href="my_bookings.php">My Bookings</a></li>
            </ul>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="small fw-semibold"><?= htmlspecialchars($_SESSION['full_name']) ?></span>
            <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4" style="max-width: 1000px;">
    <h4 class="fw-bold mb-1">My Bookings & Tracking</h4>
    <p class="text-muted small mb-4">View your reserved cattle, upload payment slips, and track delivery status.</p>

    <?php if(empty($bookings)): ?>
        <div class="bg-white p-5 rounded-3 border text-center">
            <p class="text-muted mb-3">You haven't booked any cattle yet.</p>
            <a href="index.php" class="btn btn-success btn-sm">Browse Available Cattle</a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-3 border overflow-hidden">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>ORDER REF</th>
                        <th>CATTLE</th>
                        <th>FULFILLMENT</th>
                        <th>TOTAL AMOUNT</th>
                        <th>PAYMENT</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($bookings as $b): ?>
                    <tr>
                        <td class="fw-bold"><?= $b['order_ref'] ?><br><span class="text-muted fw-normal"><?= date('d M Y', strtotime($b['created_at'])) ?></span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= htmlspecialchars($b['photo_url']) ?>" width="45" height="35" class="rounded object-fit-cover">
                                <div><strong><?= $b['tag_number'] ?></strong><br><?= $b['breed_name'] ?></div>
                            </div>
                        </td>
                        <td><?= str_replace('_', ' ', $b['delivery_method']) ?></td>
                        <td class="fw-bold">RM <?= number_format($b['total_amount'], 2) ?></td>
                        <td><span class="badge <?= $b['payment_status']=='Paid'?'bg-success':'bg-warning text-dark' ?>"><?= $b['payment_status'] ?></span></td>
                        <td><span class="badge bg-secondary"><?= str_replace('_', ' ', $b['order_status']) ?></span></td>
                        <td><a href="booking_tracker.php?order_id=<?= $b['order_id'] ?>" class="btn btn-sm btn-success">Track & Pay</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>