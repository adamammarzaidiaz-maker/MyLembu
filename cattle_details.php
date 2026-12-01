<?php
require_once 'config/db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT c.*, cat.breed_name, cat.purpose, cat.description 
                       FROM cattles c JOIN cattle_categories cat ON c.category_id = cat.category_id 
                       WHERE c.cattle_id = ?");
$stmt->execute([$id]);
$cattle = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cattle) die("Cattle record not found.");

// Proses Tempahan (Booking Submission - FR-05)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_booking'])) {
    requireRole('Buyer');
    
    $delivery_method = $_POST['delivery_method'];
    $delivery_address = ($delivery_method === 'Farm_Delivery') ? trim($_POST['delivery_address']) : 'Self-Pickup at MyLembu Farm, Melaka';
    $delivery_fee = ($delivery_method === 'Farm_Delivery') ? 150.00 : 0.00;
    $total_amount = $cattle['price'] + $delivery_fee;
    $order_ref = '#ORD-' . date('Y') . '-' . rand(100, 999);

    try {
        $pdo->beginTransaction();
        
        // Kunci baris lembu untuk elakkan tempahan berganda (BR-01)
        $check = $pdo->prepare("SELECT status FROM cattles WHERE cattle_id = ? FOR UPDATE");
        $check->execute([$id]);
        if ($check->fetchColumn() !== 'Available') {
            throw new Exception("Item currently reserved by another buyer.");
        }

        // 1. Cipta rekod orders
        $insOrder = $pdo->prepare("INSERT INTO orders (buyer_id, order_ref, delivery_method, delivery_address, delivery_fee, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
        $insOrder->execute([$_SESSION['user_id'], $order_ref, $delivery_method, $delivery_address, $delivery_fee, $total_amount]);
        $order_id = $pdo->lastInsertId();

        // 2. Cipta rekod order_items
        $insItem = $pdo->prepare("INSERT INTO order_items (order_id, cattle_id, unit_price) VALUES (?, ?, ?)");
        $insItem->execute([$order_id, $id, $cattle['price']]);

        // 3. Kunci status lembu kepada Reserved
        $updCattle = $pdo->prepare("UPDATE cattles SET status = 'Reserved' WHERE cattle_id = ?");
        $updCattle->execute([$id]);

        $pdo->commit();
        header("Location: booking_tracker.php?order_id=" . $order_id);
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Cattle <?= htmlspecialchars($cattle['tag_number']) ?> — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="p-4">
<div class="container" style="max-width: 900px;">
    <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">← Back to Catalog</a>
    <?php if(isset($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-5">
                <img src="<?= htmlspecialchars($cattle['photo_url']) ?>" class="img-fluid h-100" style="object-fit: cover;" alt="Cattle">
            </div>
            <div class="col-md-7 p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark"><?= htmlspecialchars($cattle['tag_number']) ?></span>
                    <span class="badge bg-success"><?= $cattle['status'] ?></span>
                </div>
                <h3 class="fw-bold"><?= htmlspecialchars($cattle['breed_name']) ?></h3>
                <h4 class="text-success fw-bold mb-3">RM <?= number_format($cattle['price'], 2) ?></h4>
                
                <div class="row g-2 mb-3 small bg-light p-2 rounded">
                    <div class="col-4"><strong>Age:</strong> <?= $cattle['age_months'] ?> Months</div>
                    <div class="col-4"><strong>Weight:</strong> <?= $cattle['weight_kg'] ?> kg</div>
                    <div class="col-4"><strong>Purpose:</strong> <?= htmlspecialchars($cattle['purpose']) ?></div>
                </div>

                <p class="small text-muted"><strong>Feeding & Health Info:</strong><br><?= nl2br(htmlspecialchars($cattle['feeding_info'])) ?></p>

                <?php if($cattle['status'] === 'Available'): ?>
                    <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] === 'Buyer'): ?>
                        <form method="POST" class="mt-3 border-top pt-3">
                            <label class="form-label fw-bold small">Select Fulfillment Method:</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="delivery_method" id="optPickup" value="Pickup" checked onclick="toggleAddress(false)">
                                <label class="form-check-label small" for="optPickup">Self-Pickup at MyLembu Farm, Melaka (RM 0.00)</label>
                            </div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="delivery_method" id="optDelivery" value="Farm_Delivery" onclick="toggleAddress(true)">
                                <label class="form-check-label small" for="optDelivery">In-House Farm Delivery (Flat Rate RM 150.00 - Melaka Only)</label>
                            </div>

                            <div id="addressBox" class="mb-3 d-none">
                                <label class="form-label small fw-semibold">Delivery Address (Melaka):</label>
                                <textarea name="delivery_address" id="delivery_address" class="form-control form-control-sm" rows="2" placeholder="Enter full street address in Melaka..."></textarea>
                            </div>

                            <button type="submit" name="submit_booking" class="btn btn-success w-100 fw-bold">Confirm & Book Cattle</button>
                        </form>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-success w-100 mt-3">Login as Buyer to Book This Cattle</a>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-warning mt-3 mb-0">This cattle is currently <strong><?= $cattle['status'] ?></strong>.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    <script src="assets/js/script.js"></script>
function toggleAddress(show) {
    const box = document.getElementById('addressBox');
    const field = document.getElementById('delivery_address');
    if (show) {
        box.classList.remove('d-none');
        field.required = true;
    } else {
        box.classList.add('d-none');
        field.required = false;
    }
}
</script>
</body>
</html>