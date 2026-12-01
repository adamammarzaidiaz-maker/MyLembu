<?php
require_once 'config/db.php';
requireRole('Farmer');

$msg = '';
$err = '';

// 1. TAMBAH LEMBU BAHARU (CREATE - FR-03)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_cattle'])) {
    $category_id = (int)$_POST['category_id'];
    $tag_number = strtoupper(trim($_POST['tag_number']));
    $age_months = (int)$_POST['age_months'];
    $weight_kg = (float)$_POST['weight_kg'];
    $feeding_info = trim($_POST['feeding_info']);
    $price = (float)$_POST['price'];

    // Semak tag_number unik
    $chk = $pdo->prepare("SELECT cattle_id FROM cattles WHERE tag_number = ?");
    $chk->execute([$tag_number]);

    if ($chk->fetch()) {
        $err = "Tag number ($tag_number) already exists in inventory.";
    } else {
        $photo_url = 'https://images.unsplash.com/photo-1546445317-29f4545e9d53?w=600';

        // Muat naik gambar jika dipilih
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                if (!is_dir('assets/uploads/cattle')) {
                    mkdir('assets/uploads/cattle', 0777, true);
                }
                $newFile = 'cattle_' . time() . '_' . rand(100, 999) . '.' . $ext;
                $dest = 'assets/uploads/cattle/' . $newFile;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
                    $photo_url = $dest;
                }
            }
        }

        $stmt = $pdo->prepare("INSERT INTO cattles (category_id, tag_number, age_months, weight_kg, feeding_info, price, photo_url, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Available')");
        $stmt->execute([$category_id, $tag_number, $age_months, $weight_kg, $feeding_info, $price, $photo_url]);
        header("Location: farmer_cattle.php?added=1");
        exit();
    }
}

// 2. KEMAS KINI MAKLUMAT LEMBU (UPDATE - FR-03)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_cattle'])) {
    $cattle_id = (int)$_POST['cattle_id'];
    $category_id = (int)$_POST['category_id'];
    $age_months = (int)$_POST['age_months'];
    $weight_kg = (float)$_POST['weight_kg'];
    $feeding_info = trim($_POST['feeding_info']);
    $price = (float)$_POST['price'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE cattles SET category_id = ?, age_months = ?, weight_kg = ?, feeding_info = ?, price = ?, status = ? WHERE cattle_id = ?");
    $stmt->execute([$category_id, $age_months, $weight_kg, $feeding_info, $price, $status, $cattle_id]);
    header("Location: farmer_cattle.php?updated=1");
    exit();
}

// 3. PADAM REKOD LEMBU (DELETE - Hanya jika belum ada rekod tempahan)
if (isset($_GET['delete_id'])) {
    $del_id = (int)$_GET['delete_id'];
    try {
        $pdo->prepare("DELETE FROM cattles WHERE cattle_id = ? AND status = 'Available'")->execute([$del_id]);
        header("Location: farmer_cattle.php?deleted=1");
        exit();
    } catch (PDOException $e) {
        $err = "Cannot delete cattle that is linked to historical order records.";
    }
}

// Statistik Ringkas
$availCnt = $pdo->query("SELECT COUNT(*) FROM cattles WHERE status = 'Available'")->fetchColumn();
$resCnt = $pdo->query("SELECT COUNT(*) FROM cattles WHERE status = 'Reserved'")->fetchColumn();
$soldCnt = $pdo->query("SELECT COUNT(*) FROM cattles WHERE status = 'Sold'")->fetchColumn();

// Senarai Lembu & Kategori
$cattles = $pdo->query("SELECT c.*, cat.breed_name, cat.purpose 
                        FROM cattles c 
                        JOIN cattle_categories cat ON c.category_id = cat.category_id 
                        ORDER BY c.cattle_id DESC")->fetchAll(PDO::FETCH_ASSOC);
$categories = $pdo->query("SELECT * FROM cattle_categories ORDER BY breed_name ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cattle Inventory Management — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <!-- Tajuk & Butang Tambah Lembu -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold mb-1">Cattle Inventory Management</h3>
            <p class="text-muted small mb-0">Add, update, and monitor livestock profiles available for Melaka buyers.</p>
        </div>
        <button class="btn btn-success fw-semibold px-4" data-bs-toggle="modal" data-bs-target="#addCattleModal">
            + Add New Cattle
        </button>
    </div>

    <?php if(isset($_GET['added'])): ?><div class="alert alert-success py-2 small">New cattle added to catalog successfully.</div><?php endif; ?>
    <?php if(isset($_GET['updated'])): ?><div class="alert alert-success py-2 small">Cattle record updated successfully.</div><?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?><div class="alert alert-warning py-2 small">Cattle record removed from inventory.</div><?php endif; ?>
    <?php if($err): ?><div class="alert alert-danger py-2 small"><?= htmlspecialchars($err) ?></div><?php endif; ?>

    <!-- 3 Kad Ringkasan Status -->
    <div class="row g-3 mb-4">
        <div class="col-4">
            <div class="bg-white p-3 rounded-3 border text-center feature-card">
                <span class="text-muted small fw-bold d-block">AVAILABLE</span>
                <h4 class="fw-bold text-success mb-0"><?= (int)$availCnt ?></h4>
            </div>
        </div>
        <div class="col-4">
            <div class="bg-white p-3 rounded-3 border text-center feature-card">
                <span class="text-muted small fw-bold d-block">RESERVED</span>
                <h4 class="fw-bold text-warning mb-0"><?= (int)$resCnt ?></h4>
            </div>
        </div>
        <div class="col-4">
            <div class="bg-white p-3 rounded-3 border text-center feature-card">
                <span class="text-muted small fw-bold d-block">SOLD</span>
                <h4 class="fw-bold text-secondary mb-0"><?= (int)$soldCnt ?></h4>
            </div>
        </div>
    </div>

    <!-- Jadual Senarai Inventori -->
    <div class="bg-white rounded-3 border overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>PHOTO & TAG</th>
                        <th>BREED & PURPOSE</th>
                        <th>AGE & WEIGHT</th>
                        <th>FEEDING & HEALTH</th>
                        <th>PRICE (RM)</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cattles as $c): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?= htmlspecialchars($c['photo_url']) ?>" width="55" height="42" class="rounded object-fit-cover">
                                <strong><?= htmlspecialchars($c['tag_number']) ?></strong>
                            </div>
                        </td>
                        <td><strong><?= htmlspecialchars($c['breed_name']) ?></strong><br><span class="text-muted"><?= htmlspecialchars($c['purpose']) ?></span></td>
                        <td><?= (int)$c['age_months'] ?> mos • <?= number_format($c['weight_kg'], 0) ?> kg</td>
                        <td style="max-width: 240px;" class="text-truncate"><?= htmlspecialchars($c['feeding_info']) ?></td>
                        <td class="fw-bold">RM <?= number_format($c['price'], 2) ?></td>
                        <td>
                            <span class="badge <?= $c['status']=='Available'?'bg-success':($c['status']=='Reserved'?'bg-warning text-dark':'bg-secondary') ?>">
                                ● <?= $c['status'] ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal<?= $c['cattle_id'] ?>">Edit</button>
                            <?php if($c['status'] === 'Available'): ?>
                                <a href="farmer_cattle.php?delete_id=<?= $c['cattle_id'] ?>" onclick="return confirm('Delete this cattle record?')" class="btn btn-sm btn-outline-danger">Delete</a>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <!-- Modal Edit Lembu -->
                    <div class="modal fade" id="editModal<?= $c['cattle_id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title fw-bold">Edit Cattle <?= htmlspecialchars($c['tag_number']) ?></h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body small">
                                    <input type="hidden" name="cattle_id" value="<?= $c['cattle_id'] ?>">
                                    <div class="mb-2">
                                        <label class="form-label fw-bold">Breed Category</label>
                                        <select name="category_id" class="form-select form-select-sm" required>
                                            <?php foreach($categories as $cat): ?>
                                                <option value="<?= $cat['category_id'] ?>" <?= $cat['category_id'] == $c['category_id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($cat['breed_name']) ?> (<?= htmlspecialchars($cat['purpose']) ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-4">
                                            <label class="form-label fw-bold">Age (Months)</label>
                                            <input type="number" name="age_months" class="form-control form-control-sm" value="<?= $c['age_months'] ?>" required>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label fw-bold">Weight (kg)</label>
                                            <input type="number" step="0.01" name="weight_kg" class="form-control form-control-sm" value="<?= $c['weight_kg'] ?>" required>
                                        </div>
                                        <div class="col-4">
                                            <label class="form-label fw-bold">Price (RM)</label>
                                            <input type="number" step="0.01" name="price" class="form-control form-control-sm" value="<?= $c['price'] ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label fw-bold">Status</label>
                                        <select name="status" class="form-select form-select-sm">
                                            <?php foreach(['Available', 'Reserved', 'Sold'] as $st): ?>
                                                <option value="<?= $st ?>" <?= $c['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label fw-bold">Feeding & Health Info</label>
                                        <textarea name="feeding_info" class="form-control form-control-sm" rows="3" required><?= htmlspecialchars($c['feeding_info']) ?></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="edit_cattle" class="btn btn-success btn-sm px-4">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Lembu Baharu -->
<div class="modal fade" id="addCattleModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Add New Cattle to Inventory</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-bold">Ear Tag Number *</label>
                        <input type="text" name="tag_number" class="form-control form-control-sm" placeholder="#ML-301" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold">Breed Category *</label>
                        <select name="category_id" class="form-select form-select-sm" required>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['category_id'] ?>"><?= htmlspecialchars($cat['breed_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label fw-bold">Age (Months) *</label>
                        <input type="number" name="age_months" class="form-control form-control-sm" placeholder="26" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-bold">Weight (kg) *</label>
                        <input type="number" step="0.01" name="weight_kg" class="form-control form-control-sm" placeholder="350" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label fw-bold">Price (RM) *</label>
                        <input type="number" step="0.01" name="price" class="form-control form-control-sm" placeholder="4500" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold">Feeding & Health Info *</label>
                    <textarea name="feeding_info" class="form-control form-control-sm" rows="3" placeholder="Grass-fed with palm kernel supplement, vaccinated & dewormed." required></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label fw-bold">Upload Cattle Photo (JPG/PNG)</label>
                    <input type="file" name="photo" class="form-control form-control-sm" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="add_cattle" class="btn btn-success btn-sm px-4">Add Cattle</button>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>