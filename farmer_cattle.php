<?php
require_once 'config/db.php';
requireRole('Farmer');

// Tambah Profil Lembu Baharu (Create)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_cattle'])) {
    $tag = trim($_POST['tag_number']);
    $cat_id = $_POST['category_id'];
    $age = $_POST['age_months'];
    $weight = $_POST['weight_kg'];
    $price = $_POST['price'];
    $feeding = trim($_POST['feeding_info']);
    $status = $_POST['status'];

    $photo_url = 'https://images.unsplash.com/photo-1546445317-29f4545e9d53?w=600';
    if (!empty($_FILES['photo']['name'])) {
        $fname = 'cattle_' . time() . '_' . basename($_FILES['photo']['name']);
        $target = 'assets/uploads/cattle/' . $fname;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            $photo_url = $target;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO cattles (category_id, tag_number, age_months, weight_kg, feeding_info, price, photo_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$cat_id, $tag, $age, $weight, $feeding, $price, $photo_url, $status]);
    header("Location: farmer_cattle.php?success=added");
    exit();
}

// Padam Profil Lembu (Delete - hanya jika Available)
if (isset($_GET['delete'])) {
    $delId = $_GET['delete'];
    $pdo->prepare("DELETE FROM cattles WHERE cattle_id = ? AND status = 'Available'")->execute([$delId]);
    header("Location: farmer_cattle.php?success=deleted");
    exit();
}

// Kiraan Kad Atas
$availCount = $pdo->query("SELECT COUNT(*) FROM cattles WHERE status='Available'")->fetchColumn();
$resCount = $pdo->query("SELECT COUNT(*) FROM cattles WHERE status='Reserved'")->fetchColumn();
$soldCount = $pdo->query("SELECT COUNT(*) FROM cattles WHERE status='Sold'")->fetchColumn();

$cattleList = $pdo->query("SELECT c.*, cat.breed_name, cat.purpose FROM cattles c JOIN cattle_categories cat ON c.category_id = cat.category_id ORDER BY c.cattle_id DESC")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT * FROM cattle_categories")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cattle Inventory Management — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="farmer-wrapper">
    <!-- Sidebar Kiri -->
    <div class="farmer-sidebar d-flex flex-column">
        <h5 class="fw-bold mb-1">🐄 MyLembu</h5>
        <span class="badge bg-success mb-4 align-self-start">Serving Melaka Only</span>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item"><a href="farmer_dashboard.php" class="nav-link">Dashboard</a></li>
            <li class="nav-item"><a href="farmer_cattle.php" class="nav-link active">Cattle Management</a></li>
            <li class="nav-item"><a href="farmer_bookings.php" class="nav-link">Booking & Payments</a></li>
            <li class="nav-item"><a href="export_pdf.php?type=sales" class="nav-link">Reports (PDF)</a></li>
        </ul>
        <a href="logout.php" class="btn btn-outline-light btn-sm mt-3">Logout</a>
    </div>

    <!-- Kandungan Utama -->
    <div class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Cattle Inventory Management</h4>
                <p class="text-muted small mb-0">Manage cattle information and availability.</p>
            </div>
            <button class="btn btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#addCattleModal">+ Add New Cattle</button>
        </div>

        <!-- 3 Kad Ringkasan -->
        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="bg-white p-3 rounded-3 border"><span class="text-muted small fw-bold">AVAILABLE CATTLE</span><h3 class="fw-bold mb-0 mt-1"><?= $availCount ?> <small class="fs-6 fw-normal text-muted">heads</small></h3></div></div>
            <div class="col-md-4"><div class="bg-white p-3 rounded-3 border"><span class="text-muted small fw-bold">RESERVED CATTLE</span><h3 class="fw-bold mb-0 mt-1 text-warning"><?= $resCount ?> <small class="fs-6 fw-normal text-muted">heads</small></h3></div></div>
            <div class="col-md-4"><div class="bg-white p-3 rounded-3 border"><span class="text-muted small fw-bold">SOLD CATTLE</span><h3 class="fw-bold mb-0 mt-1 text-success"><?= $soldCount ?> <small class="fs-6 fw-normal text-muted">heads</small></h3></div></div>
        </div>

        <!-- Jadual Inventori -->
        <div class="bg-white rounded-3 border overflow-hidden">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>LIVESTOCK</th>
                        <th>TAG NUMBER</th>
                        <th>BREED</th>
                        <th>AGE & WEIGHT</th>
                        <th>PURPOSE</th>
                        <th>PRICE</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cattleList as $c): ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($c['photo_url']) ?>" width="50" height="40" class="rounded object-fit-cover"></td>
                        <td class="fw-bold"><?= htmlspecialchars($c['tag_number']) ?></td>
                        <td><?= htmlspecialchars($c['breed_name']) ?></td>
                        <td class="small"><?= $c['age_months'] ?> mos<br><span class="text-muted"><?= $c['weight_kg'] ?> kg</span></td>
                        <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($c['purpose']) ?></span></td>
                        <td class="fw-bold">RM <?= number_format($c['price'], 2) ?></td>
                        <td>
                            <span class="badge <?= $c['status']=='Available'?'bg-success':($c['status']=='Reserved'?'bg-warning text-dark':'bg-secondary') ?>">
                                ● <?= $c['status'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if($c['status'] == 'Available'): ?>
                                <a href="farmer_cattle.php?delete=<?= $c['cattle_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this cattle profile?')">Delete</a>
                            <?php else: ?>
                                <span class="text-muted small">Locked</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Lembu Baharu -->
<div class="modal fade" id="addCattleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Cattle Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Tag Number *</label>
                    <input type="text" name="tag_number" class="form-control" placeholder="#ML-143" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Category / Breed *</label>
                    <select name="category_id" class="form-select" required>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>"><?= $cat['breed_name'] ?> (<?= $cat['purpose'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Age (Months) *</label>
                    <input type="number" name="age_months" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Weight (kg) *</label>
                    <input type="number" step="0.1" name="weight_kg" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Price (RM) *</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-bold">Feeding & Health History *</label>
                    <textarea name="feeding_info" class="form-control" rows="2" required></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Cattle Photo</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold">Availability Status</label>
                    <select name="status" class="form-select">
                        <option value="Available">Available</option>
                        <option value="Reserved">Reserved</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" name="add_cattle" class="btn btn-success fw-bold">Save Cattle Profile</button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>