<?php
require_once 'config/db.php';

// Paksa pengguna log masuk dahulu jika belum ada sesi aktif
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Bina SQL JOIN dinamik mengikut kriteria penapis (FR-04)
$where = ["c.status = 'Available'"];
$params = [];

if (!empty($_GET['search'])) {
    $where[] = "(c.tag_number LIKE ? OR cat.breed_name LIKE ? OR c.feeding_info LIKE ?)";
    $searchTerm = "%" . trim($_GET['search']) . "%";
    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

if (!empty($_GET['breed'])) {
    $where[] = "c.category_id = ?";
    $params[] = (int)$_GET['breed'];
}

if (!empty($_GET['min_weight'])) {
    $where[] = "c.weight_kg >= ?";
    $params[] = (float)$_GET['min_weight'];
}

if (!empty($_GET['max_weight'])) {
    $where[] = "c.weight_kg <= ?";
    $params[] = (float)$_GET['max_weight'];
}

if (!empty($_GET['min_age'])) {
    $where[] = "c.age_months >= ?";
    $params[] = (int)$_GET['min_age'];
}

if (!empty($_GET['max_age'])) {
    $where[] = "c.age_months <= ?";
    $params[] = (int)$_GET['max_age'];
}

if (!empty($_GET['min_price'])) {
    $where[] = "c.price >= ?";
    $params[] = (float)$_GET['min_price'];
}

if (!empty($_GET['max_price'])) {
    $where[] = "c.price <= ?";
    $params[] = (float)$_GET['max_price'];
}

if (!empty($_GET['purpose']) && is_array($_GET['purpose'])) {
    $purposeClauses = [];
    foreach ($_GET['purpose'] as $p) {
        $purposeClauses[] = "cat.purpose LIKE ?";
        $params[] = "%" . trim($p) . "%";
    }
    $where[] = "(" . implode(" OR ", $purposeClauses) . ")";
}

$sql = "SELECT c.*, cat.breed_name, cat.purpose 
        FROM cattles c 
        JOIN cattle_categories cat ON c.category_id = cat.category_id 
        WHERE " . implode(" AND ", $where) . " 
        ORDER BY c.cattle_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cattles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tarik senarai baka untuk dropdown penapis
$categories = $pdo->query("SELECT * FROM cattle_categories ORDER BY breed_name ASC")->fetchAll(PDO::FETCH_ASSOC);
$selectedPurposes = $_GET['purpose'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Available Cattle — MyLembu Melaka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <!-- Tajuk & Lencana Pengesahan -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold mb-1">Browse Available Cattle</h3>
            <p class="text-muted small mb-0">Explore cattle available from our local farm in Melaka.</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">● Serving Melaka Only</span>
            <span class="badge bg-white text-dark border px-3 py-2 rounded-pill">Single-Farm Verified</span>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sidebar Penapis Kiri (FR-04) -->
        <div class="col-lg-3">
            <form method="GET" action="index.php" class="bg-white p-4 rounded-3 border filter-sidebar">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Filter Cattle</h6>
                    <a href="index.php" class="small text-success text-decoration-none fw-semibold">Reset all</a>
                </div>

                <!-- Breed -->
                <div class="mb-3">
                    <label class="form-label small fw-bold">Breed</label>
                    <select name="breed" class="form-select form-select-sm">
                        <option value="">All Breeds</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['category_id'] ?>" <?= (isset($_GET['breed']) && $_GET['breed'] == $cat['category_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['breed_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Weight Range -->
                <div class="mb-3">
                    <label class="form-label small fw-bold">Weight Range (kg)</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="min_weight" class="form-control form-control-sm" placeholder="Min (250)" value="<?= htmlspecialchars($_GET['min_weight'] ?? '') ?>">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_weight" class="form-control form-control-sm" placeholder="Max (600)" value="<?= htmlspecialchars($_GET['max_weight'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- Age Range -->
                <div class="mb-3">
                    <label class="form-label small fw-bold">Age Range (Months)</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="min_age" class="form-control form-control-sm" placeholder="Min (18)" value="<?= htmlspecialchars($_GET['min_age'] ?? '') ?>">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_age" class="form-control form-control-sm" placeholder="Max (36)" value="<?= htmlspecialchars($_GET['max_age'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- Price Range -->
                <div class="mb-3">
                    <label class="form-label small fw-bold">Price Range (RM)</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min (3000)" value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>">
                        </div>
                        <div class="col-6">
                            <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max (12000)" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- Cattle Purpose -->
                <div class="mb-4">
                    <label class="form-label small fw-bold">Cattle Purpose</label>
                    <?php foreach(['Qurban', 'Aqiqah', 'Meat'] as $purpose): ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="purpose[]" value="<?= $purpose ?>" id="p_<?= $purpose ?>" <?= in_array($purpose, $selectedPurposes) ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="p_<?= $purpose ?>"><?= $purpose ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn btn-success w-100 fw-semibold btn-sm py-2">Apply Filters</button>
            </form>
        </div>

        <!-- Bahagian Kanan: Bar Carian & Grid Katalog Lembu -->
        <div class="col-lg-9">
            <!-- Bar Carian -->
            <form method="GET" action="index.php" class="bg-white p-2 rounded-3 border mb-4 d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2">
                <input type="text" name="search" class="form-control border-0 shadow-none" placeholder="Search Cattle (e.g. Tag #ML-204, Kedah-Kelantan...)" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <div class="d-flex align-items-center justify-content-end gap-2 px-2">
                    <span class="text-muted small text-nowrap">Showing <strong><?= count($cattles) ?></strong> available cattle</span>
                    <button type="submit" class="btn btn-outline-success btn-sm px-3">Search</button>
                </div>
            </form>

            <!-- Grid Kad Lembu -->
            <?php if (empty($cattles)): ?>
                <div class="bg-white p-5 rounded-3 border text-center">
                    <h5 class="fw-bold mb-2">No Cattle Matched Your Filter</h5>
                    <p class="text-muted small mb-3">Try adjusting your weight, age, or price range criteria.</p>
                    <a href="index.php" class="btn btn-success btn-sm px-4">Reset Filters</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($cattles as $row): ?>
                        <div class="col-sm-6 col-md-4 reveal-on-scroll">
                            <div class="bg-white rounded-3 border overflow-hidden h-100 d-flex flex-column cattle-card">
                                <div class="position-relative cattle-img-wrapper">
                                    <img src="<?= htmlspecialchars($row['photo_url']) ?>" alt="<?= htmlspecialchars($row['tag_number']) ?>" class="w-100" style="height: 210px; object-fit: cover;">
                                    <span class="badge bg-dark position-absolute top-0 start-0 m-2"><?= htmlspecialchars($row['tag_number']) ?></span>
                                    <span class="badge bg-white text-success border position-absolute top-0 end-0 m-2">● Available</span>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($row['breed_name']) ?></h6>
                                    <p class="text-muted small mb-3">
                                        <?= (int)$row['age_months'] ?> mos • <?= number_format($row['weight_kg'], 0) ?> kg • <?= htmlspecialchars($row['purpose']) ?>
                                    </p>
                                    <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                                        <div>
                                            <span class="text-muted d-block" style="font-size: 0.7rem;">Price</span>
                                            <strong class="text-dark">RM <?= number_format($row['price'], 2) ?></strong>
                                        </div>
                                        <a href="cattle_details.php?id=<?= $row['cattle_id'] ?>" class="btn btn-success btn-sm px-3">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>