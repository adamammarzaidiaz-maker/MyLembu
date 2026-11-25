<?php
require_once 'config/db.php';

// Bina SQL JOIN dinamik mengikut kriteria penapis (FR-04)
$where = ["c.status = 'Available'"];
$params = [];

if (!empty($_GET['search'])) {
    $where[] = "(c.tag_number LIKE ? OR cat.breed_name LIKE ?)";
    $params[] = "%" . $_GET['search'] . "%";
    $params[] = "%" . $_GET['search'] . "%";
}
if (!empty($_GET['breed']) && $_GET['breed'] !== 'All') {
    $where[] = "cat.breed_name = ?";
    $params[] = $_GET['breed'];
}
if (!empty($_GET['min_weight'])) {
    $where[] = "c.weight_kg >= ?";
    $params[] = $_GET['min_weight'];
}
if (!empty($_GET['max_weight'])) {
    $where[] = "c.weight_kg <= ?";
    $params[] = $_GET['max_weight'];
}
if (!empty($_GET['min_age'])) {
    $where[] = "c.age_months >= ?";
    $params[] = $_GET['min_age'];
}
if (!empty($_GET['max_age'])) {
    $where[] = "c.age_months <= ?";
    $params[] = $_GET['max_age'];
}
if (!empty($_GET['min_price'])) {
    $where[] = "c.price >= ?";
    $params[] = $_GET['min_price'];
}
if (!empty($_GET['max_price'])) {
    $where[] = "c.price <= ?";
    $params[] = $_GET['max_price'];
}
if (!empty($_GET['purpose'])) {
    $purposeClauses = [];
    foreach ($_GET['purpose'] as $p) {
        $purposeClauses[] = "cat.purpose LIKE ?";
        $params[] = "%$p%";
    }
    $where[] = "(" . implode(" OR ", $purposeClauses) . ")";
}

$sql = "SELECT c.*, cat.breed_name, cat.purpose 
        FROM cattles c 
        JOIN cattle_categories cat ON c.category_id = cat.category_id 
        WHERE " . implode(" AND ", $where) . " ORDER BY c.cattle_id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cattles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Dapatkan senarai baka unik untuk dropdown
$breeds = $pdo->query("SELECT DISTINCT breed_name FROM cattle_categories")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MyLembu — Browse Available Cattle</title>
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
                <li class="nav-item"><a class="nav-link active fw-bold text-success" href="index.php">Browse Cattle</a></li>
                <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'Buyer'): ?>
                    <li class="nav-item"><a class="nav-link" href="my_bookings.php">My Bookings</a></li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if(isset($_SESSION['user_id'])): ?>
                <span class="small fw-semibold"><?= htmlspecialchars($_SESSION['full_name']) ?> (<?= $_SESSION['role'] ?>)</span>
                <?php if($_SESSION['role'] == 'Farmer'): ?>
                    <a href="farmer_dashboard.php" class="btn btn-sm btn-success">Farm Workspace</a>
                <?php elseif($_SESSION['role'] == 'Admin'): ?>
                    <a href="admin_users.php" class="btn btn-sm btn-dark">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-sm btn-success px-3">Buyer Account / Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-0">Browse Available Cattle</h3>
            <p class="text-muted small mb-0">Explore cattle available from our local farm in Melaka.</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge-melaka">● Serving Melaka Only</span>
            <span class="badge bg-light text-dark border">Single-Farm Verified</span>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sidebar Penapis (Kiri) -->
        <div class="col-lg-3">
            <form method="GET" action="index.php" class="bg-white p-3 rounded-3 border">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Filter Cattle</h6>
                    <a href="index.php" class="text-decoration-none small text-success">Reset all</a>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Breed</label>
                    <select name="breed" class="form-select form-select-sm">
                        <option value="All">All Breeds</option>
                        <?php foreach($breeds as $b): ?>
                            <option value="<?= $b ?>" <?= (($_GET['breed'] ?? '') == $b) ? 'selected' : '' ?>><?= $b ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Weight Range (kg)</label>
                    <div class="row g-2">
                        <div class="col-6"><input type="number" name="min_weight" class="form-control form-control-sm" placeholder="Min (250)" value="<?= htmlspecialchars($_GET['min_weight'] ?? '') ?>"></div>
                        <div class="col-6"><input type="number" name="max_weight" class="form-control form-control-sm" placeholder="Max (600)" value="<?= htmlspecialchars($_GET['max_weight'] ?? '') ?>"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Age Range (Months)</label>
                    <div class="row g-2">
                        <div class="col-6"><input type="number" name="min_age" class="form-control form-control-sm" placeholder="Min (18)" value="<?= htmlspecialchars($_GET['min_age'] ?? '') ?>"></div>
                        <div class="col-6"><input type="number" name="max_age" class="form-control form-control-sm" placeholder="Max (36)" value="<?= htmlspecialchars($_GET['max_age'] ?? '') ?>"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Price Range (RM)</label>
                    <div class="row g-2">
                        <div class="col-6"><input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min (3000)" value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>"></div>
                        <div class="col-6"><input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max (12000)" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Cattle Purpose</label>
                    <?php $selPurposes = $_GET['purpose'] ?? []; ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="purpose[]" value="Qurban" id="pQurban" <?= in_array('Qurban', $selPurposes) ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="pQurban">Qurban</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="purpose[]" value="Aqiqah" id="pAqiqah" <?= in_array('Aqiqah', $selPurposes) ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="pAqiqah">Aqiqah</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="purpose[]" value="Meat" id="pMeat" <?= in_array('Meat', $selPurposes) ? 'checked' : '' ?>>
                        <label class="form-check-label small" for="pMeat">Meat</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 btn-sm fw-semibold">Apply Filters</button>
            </form>
        </div>

        <!-- Grid Katalog Lembu (Kanan) -->
        <div class="col-lg-9">
            <form method="GET" action="index.php" class="bg-white p-2 rounded-3 border mb-3 d-flex justify-content-between align-items-center">
                <input type="text" name="search" class="form-control border-0 form-control-sm" placeholder="Search Cattle (e.g. Tag #ML-204, Kedah-Kelantan...)" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <span class="text-muted small text-nowrap px-3">Showing <?= count($cattles) ?> available cattle</span>
                <button type="submit" class="btn btn-sm btn-outline-success">Search</button>
            </form>

            <div class="row g-3">
                <?php if(empty($cattles)): ?>
                    <div class="col-12"><div class="alert alert-warning">No available cattle matching your filter criteria.</div></div>
                <?php endif; ?>

                <?php foreach($cattles as $row): ?>
                <div class="col-md-4">
                    <div class="cattle-card h-100 d-flex flex-column">
                        <div class="cattle-img-wrapper">
                            <span class="tag-badge"><?= htmlspecialchars($row['tag_number']) ?></span>
                            <span class="status-pill">● <?= $row['status'] ?></span>
                            <img src="<?= htmlspecialchars($row['photo_url']) ?>" alt="Cattle">
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($row['breed_name']) ?></h6>
                            <p class="text-muted small mb-3"><?= $row['age_months'] ?> mos • <?= number_format($row['weight_kg'], 0) ?> kg • <?= htmlspecialchars($row['purpose']) ?></p>
                            <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                                <div>
                                    <span class="text-muted d-block" style="font-size: 0.7rem;">Price</span>
                                    <span class="fw-bold text-dark fs-6">RM <?= number_format($row['price'], 2) ?></span>
                                </div>
                                <a href="cattle_details.php?id=<?= $row['cattle_id'] ?>" class="btn btn-success btn-sm px-3">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>