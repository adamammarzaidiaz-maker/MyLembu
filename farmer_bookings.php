<?php
require_once 'config/db.php';
requireRole('Farmer');

// Kemas kini Status Bayaran & Penghantaran (FR-07 / BR-03)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $order_id = (int)$_POST['order_id'];
    $cattle_id = (int)$_POST['cattle_id'];
    $payment_status = $_POST['payment_status'];
    $order_status = $_POST['order_status'];

    $pdo->beginTransaction();
    $pdo->prepare("UPDATE orders SET payment_status = ?, order_status = ? WHERE order_id = ?")
        ->execute([$payment_status, $order_status, $order_id]);

    // Segerakkan status lembu mengikut BR-03
    if ($order_status === 'Completed') {
        $pdo->prepare("UPDATE cattles SET status = 'Sold' WHERE cattle_id = ?")->execute([$cattle_id]);
    } elseif (in_array($order_status, ['Cancelled', 'Expired'])) {
        $pdo->prepare("UPDATE cattles SET status = 'Available' WHERE cattle_id = ?")->execute([$cattle_id]);
    } else {
        $pdo->prepare("UPDATE cattles SET status = 'Reserved' WHERE cattle_id = ?")->execute([$cattle_id]);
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking & Payment Verification — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Booking & Payment Verification</h3>
        <p class="text-muted small mb-0">Verify manual bank transfer receipts and manage pickup or in-house farm delivery statuses.</p>
    </div>

    <?php if(isset($_GET['updated'])): ?>
        <div class="alert alert-success py-2 small">Order payment and fulfillment status updated successfully.</div>
    <?php endif; ?>

    <div class="bg-white rounded-3 border overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>ORDER REF</th>
                        <th>BUYER DETAILS</th>
                        <th>CATTLE</th>
                        <th>FULFILLMENT & ADDRESS</th>
                        <th>TOTAL (RM)</th>
                        <th>RECEIPT SLIP</th>
                        <th>UPDATE STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($orders)): ?>
                        <tr><td colspan="7" class="text-center py-4 text-muted">No customer bookings received yet.</td></tr>
                    <?php else: ?>
                        <?php foreach($orders as $o): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($o['order_ref']) ?><br><span class="text-muted fw-normal"><?= date('d M Y, h:i A', strtotime($o['created_at'])) ?></span></td>
                            <td><strong><?= htmlspecialchars($o['full_name']) ?></strong><br><span class="text-muted"><?= htmlspecialchars($o['phone_no']) ?></span></td>
                            <td><strong><?= htmlspecialchars($o['tag_number']) ?></strong><br><?= htmlspecialchars($o['breed_name']) ?></td>
                            <td style="max-width: 210px;">
                                <span class="badge bg-light text-dark border mb-1"><?= str_replace('_', ' ', $o['delivery_method']) ?></span><br>
                                <span class="text-muted"><?= htmlspecialchars($o['delivery_address'] ?: 'Self-Pickup at Jasin Farm') ?></span>
                            </td>
                            <td class="fw-bold">RM <?= number_format($o['total_amount'], 2) ?></td>
                            <td>
                                <?php if(!empty($o['receipt_url'])): ?>
                                    <a href="<?= htmlspecialchars($o['receipt_url']) ?>" target="_blank" class="btn btn-sm btn-outline-success">View Receipt</a>
                                <?php else: ?>
                                    <span class="text-muted">Not uploaded</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="POST" class="d-flex flex-column gap-1" style="min-width: 170px;">
                                    <input type="hidden" name="order_id" value="<?= $o['order_id'] ?>">
                                    <input type="hidden" name="cattle_id" value="<?= $o['cattle_id'] ?>">
                                    
                                    <select name="payment_status" class="form-select form-select-sm">
                                        <option value="Pending" <?= $o['payment_status'] === 'Pending' ? 'selected' : '' ?>>Pay: Pending</option>
                                        <option value="Paid" <?= $o['payment_status'] === 'Paid' ? 'selected' : '' ?>>Pay: Paid</option>
                                    </select>

                                    <select name="order_status" class="form-select form-select-sm">
                                        <?php foreach(['Pending', 'Confirmed', 'Ready_for_Pickup', 'Out_for_Delivery', 'Completed', 'Cancelled'] as $st): ?>
                                            <option value="<?= $st ?>" <?= $o['order_status'] === $st ? 'selected' : '' ?>><?= str_replace('_', ' ', $st) ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit" name="update_order" class="btn btn-sm btn-success fw-semibold">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>