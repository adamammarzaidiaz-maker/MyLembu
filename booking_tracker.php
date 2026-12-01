<?php
require_once 'config/db.php';
requireRole('Buyer');

$order_id = $_GET['order_id'] ?? 0;

// Muat naik resit bayaran manual
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['receipt_file'])) {
    $file = $_FILES['receipt_file'];
    if ($file['error'] === 0 && $file['size'] <= 5 * 1024 * 1024) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'receipt_' . $order_id . '_' . time() . '.' . $ext;
        $dest = 'assets/uploads/receipts/' . $filename;
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            $pdo->prepare("UPDATE orders SET receipt_url = ? WHERE order_id = ? AND buyer_id = ?")->execute([$dest, $order_id, $_SESSION['user_id']]);
            $msg = "Payment receipt uploaded! Awaiting farmer verification.";
        }
    }
}

$stmt = $pdo->prepare("SELECT o.*, c.tag_number, c.age_months, c.weight_kg, c.price, c.photo_url, cat.breed_name, cat.purpose 
                       FROM orders o 
                       JOIN order_items oi ON o.order_id = oi.order_id 
                       JOIN cattles c ON oi.cattle_id = c.cattle_id 
                       JOIN cattle_categories cat ON c.category_id = cat.category_id 
                       WHERE o.order_id = ? AND o.buyer_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) die("Order not found.");

// Tentukan tahap 5-Step Progress Tracker
$step = 1;
if ($order['receipt_url']) $step = 2;
if ($order['payment_status'] === 'Paid' || $order['order_status'] === 'Confirmed') $step = 3;
if (in_array($order['order_status'], ['Out_for_Delivery', 'Ready_for_Pickup'])) $step = 4;
if ($order['order_status'] === 'Completed') $step = 5;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Booking <?= $order['order_ref'] ?> — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="p-4">
<div class="container" style="max-width: 1100px;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">Track your booking</h4>
            <p class="text-muted small mb-0">From the farm to your doorstep, stay updated every step of the way.</p>
        </div>
        <a href="my_bookings.php" class="btn btn-outline-secondary btn-sm">← Back to My Bookings</a>
    </div>

    <?php if(isset($msg)): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>

    <!-- Kad Progress Bar 5-Langkah -->
    <div class="bg-white p-4 rounded-3 border mb-4">
        <div class="row border-bottom pb-3 mb-3 align-items-center">
            <div class="col-md-3">
                <span class="text-muted small d-block">Order Reference</span>
                <strong class="fs-5"><?= $order['order_ref'] ?></strong>
            </div>
            <div class="col-md-3">
                <span class="text-muted small d-block">Booking Date</span>
                <strong><?= date('d M Y, h:i A', strtotime($order['created_at'])) ?></strong>
            </div>
            <div class="col-md-3">
                <span class="text-muted small d-block">Total Price</span>
                <strong class="fs-5 text-success">RM <?= number_format($order['total_amount'], 2) ?></strong>
            </div>
            <div class="col-md-3 text-md-end">
                <span class="text-muted small d-block">Order Status</span>
                <span class="badge bg-warning text-dark px-3 py-2"><?= str_replace('_', ' ', $order['order_status']) ?></span>
            </div>
        </div>

        <div class="stepper-wrapper">
            <div class="stepper-item <?= $step >= 1 ? 'completed' : '' ?>">
                <div class="step-counter">✓</div>
                <div class="small fw-semibold">Request Submitted</div>
            </div>
            <div class="stepper-item <?= $step > 2 ? 'completed' : ($step == 2 ? 'active' : '') ?>">
                <div class="step-counter">2</div>
                <div class="small fw-semibold">Payment Verification</div>
            </div>
            <div class="stepper-item <?= $step > 3 ? 'completed' : ($step == 3 ? 'active' : '') ?>">
                <div class="step-counter">3</div>
                <div class="small fw-semibold">Order Confirmed</div>
            </div>
            <div class="stepper-item <?= $step > 4 ? 'completed' : ($step == 4 ? 'active' : '') ?>">
                <div class="step-counter">4</div>
                <div class="small fw-semibold"><?= $order['delivery_method'] == 'Farm_Delivery' ? 'Out for Delivery' : 'Ready for Pickup' ?></div>
            </div>
            <div class="stepper-item <?= $step == 5 ? 'completed' : '' ?>">
                <div class="step-counter">5</div>
                <div class="small fw-semibold">Order Completed</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Kiri: Butiran Lembu & Alamat Penghantaran -->
        <div class="col-md-6">
            <div class="bg-white p-4 rounded-3 border h-100">
                <h6 class="fw-bold mb-3">Your Booked Cattle & Fulfillment</h6>
                <div class="d-flex gap-3 mb-3">
                    <img src="<?= htmlspecialchars($order['photo_url']) ?>" width="120" height="100" class="rounded object-fit-cover">
                    <div>
                        <span class="badge bg-dark mb-1"><?= $order['tag_number'] ?></span>
                        <h5 class="fw-bold mb-1"><?= $order['breed_name'] ?></h5>
                        <p class="small text-muted mb-1"><?= $order['weight_kg'] ?> kg • <?= $order['age_months'] ?> months • <?= $order['purpose'] ?></p>
                        <strong class="text-success">Base Price: RM <?= number_format($order['price'], 2) ?></strong>
                    </div>
                </div>
                <div class="bg-light p-3 rounded small">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Fulfillment Method:</span>
                        <strong><?= str_replace('_', ' ', $order['delivery_method']) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Delivery Fee:</span>
                        <strong>RM <?= number_format($order['delivery_fee'], 2) ?></strong>
                    </div>
                    <div class="border-top pt-2">
                        <span class="text-muted d-block">Location / Delivery Address:</span>
                        <strong><?= htmlspecialchars($order['delivery_address']) ?></strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kanan: Manual Bank Transfer & Muat Naik Resit -->
        <div class="col-md-6">
            <div class="bg-white p-4 rounded-3 border h-100">
                <h6 class="fw-bold mb-2">Manual Bank Transfer</h6>
                <p class="small text-muted">Transfer the exact amount below and use your order reference as payment description.</p>
                <div class="bg-light p-3 rounded mb-3 small">
                    <div class="d-flex justify-content-between mb-1"><span>Bank Name:</span><strong>Maybank Islamic Berhad</strong></div>
                    <div class="d-flex justify-content-between mb-1"><span>Account Holder:</span><strong>MYLEMBU AGRO FARM ENTERPRISE</strong></div>
                    <div class="d-flex justify-content-between mb-1"><span>Account Number:</span><strong id="accNo">5642 8819 8921</strong></div>
                    <div class="d-flex justify-content-between border-top pt-2 mt-2">
                        <span>Exact Transfer Total:</span>
                        <strong class="text-success fs-6">RM <?= number_format($order['total_amount'], 2) ?></strong>
                    </div>
                </div>

                <?php if($order['receipt_url']): ?>
                    <div class="alert alert-info small py-2">
                        ✓ Receipt Uploaded: <a href="<?= $order['receipt_url'] ?>" target="_blank">View Uploaded Slip</a>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <label class="form-label small fw-semibold">Upload Payment Receipt (JPG, PNG, PDF - Max 5MB)</label>
                    <input type="file" name="receipt_file" class="form-control form-control-sm mb-2" accept=".jpg,.jpeg,.png,.pdf" required>
                    <button type="submit" class="btn btn-success w-100 btn-sm fw-bold">Confirm & Upload Receipt</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>