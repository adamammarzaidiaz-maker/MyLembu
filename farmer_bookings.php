<?php
require_once 'config/db.php';
requireRole('Farmer');

// Kemaskini Status Pesanan & Bayaran (FR-07 / BR-03)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $oid = $_POST['order_id'];
    $cid = $_POST['cattle_id'];
    $pay_status = $_POST['payment_status'];
    $ord_status = $_POST['order_status'];

    $pdo->beginTransaction();
    $pdo->prepare("UPDATE orders SET payment_status = ?, order_status = ? WHERE order_id = ?")->execute([$pay_status, $ord_status, $oid]);

    // Aturan status lembu automatik (BR-03)
    if ($ord_status === 'Completed') {
        $pdo->prepare("UPDATE cattles SET status = 'Sold' WHERE cattle_id = ?")->execute([$cid]);
    } elseif (in_array($ord_status, ['Cancelled', 'Expired'])) {
        $pdo->prepare("UPDATE cattles SET status = 'Available' WHERE cattle_id = ?")->execute([$cid]);
    } else {
        $pdo->prepare("UPDATE cattles SET status = 'Reserved' WHERE cattle_id = ?")->execute([$cid]);
    }
    $pdo->commit();
    header("Location: farmer_bookings.php?updated=1");
    exit();
}

$orders = $pdo->query("SELECT o.*, u.full_name, u.phone_no, c.cattle_id, c.tag_number, cat.breed_name 
                       FROM orders o 
                       JOIN users u ON o.buyer_id = u.user_id 
                       JOIN order_items oi ON o.order_id = oi.order_id 
                       JOIN cattles c ON oi.cattle_id = c.cattle_id 
                       JOIN cattle_categories cat ON c.category_id = cat.category_id 
                       ORDER BY o.created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking & Delivery Management — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="farmer-wrapper">
    <div class="farmer-sidebar d-flex flex-column">
        <h5 class="fw-bold mb-1">🐄 MyLembu</h5>
        <span class="badge bg-success mb-4 align-self-start">Serving Melaka Only</span>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item"><a href="farmer_dashboard.php" class="nav-link">Dashboard</a></li>
            <li class="nav-item"><a href="farmer_cattle.php" class="nav-link">Cattle Management</a></li>
            <li class="nav-item"><a href="farmer_bookings.php" class="nav-link active">Booking & Payments</a></li>
            <li class="nav-item"><a href="export_pdf.php?type=sales" class="nav-link">Reports (PDF)</a></li>
        </ul>
        <a href="logout.php" class="btn btn-outline-light btn-sm mt-3">Logout</a>
    </div>

    <div class="flex-grow-1 p-4">
        <h4 class="fw-bold mb-3">Booking, Payment & In-House Delivery Management</h4>
        <?php if(isset($_GET['updated'])): ?><div class="alert alert-success py-2">Order & Cattle status updated successfully!</div><?php endif; ?>

        <div class="bg-white rounded-3 border overflow-hidden">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>REF & BUYER</th>
                        <th>CATTLE</th>
                        <th>FULFILLMENT & ADDRESS</th>
                        <th>TOTAL & RECEIPT</th>
                        <th>UPDATE STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $o): ?>
                    <tr>
                        <td>
                            <strong><?= $o['order_ref'] ?></strong><br>
                            <?= htmlspecialchars($o['full_name']) ?> (<?= $o['phone_no'] ?>)
                        </td>
                        <td><strong><?= $o['tag_number'] ?></strong><br><?= $o['breed_name'] ?></td>
                        <td>
                            <span class="badge bg-info text-dark"><?= str_replace('_', ' ', $o['delivery_method']) ?></span><br>
                            <span class="text-muted"><?= htmlspecialchars($o['delivery_address']) ?></span>
                        </td>
                        <td>
                            <strong>RM <?= number_format($o['total_amount'], 2) ?></strong><br>
                            <?php if($o['receipt_url']): ?>
                                <a href="<?= $o['receipt_url'] ?>" target="_blank" class="text-success fw-bold">View Receipt</a>
                            <?php else: ?>
                                <span class="text-danger">No Receipt</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" class="d-flex gap-1">
                                <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                                <input type="hidden" name="cattle_id" value="<?= $o['cattle_id'] ?>">
                                <select name="payment_status" class="form-select form-select-sm" style="width: 100px;">
                                    <option value="Pending" <?= $o['payment_status']=='Pending'?'selected':'' ?>>Pending</option>
                                    <option value="Paid" <?= $o['payment_status']=='Paid'?'selected':'' ?>>Paid</option>
                                </select>
                                <select name="order_status" class="form-select form-select-sm" style="width: 155px;">
                                    <?php foreach(['Pending','Confirmed','Out_for_Delivery','Ready_for_Pickup','Completed','Cancelled'] as $st): ?>
                                        <option value="<?= $st ?>" <?= $o['order_status']==$st?'selected':'' ?>><?= str_replace('_',' ',$st) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" name="update_order" class="btn btn-sm btn-success">Save</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>