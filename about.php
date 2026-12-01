<?php
require_once 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Senarai Rasmi Pasukan Pembangun MyLembu (DITU3934 / DITM2123 - S3G1)
$teamMembers = [
    [
        'name' => 'Muhammad Hail Amirullah Bin Hail Maizie',
        'matric' => 'D032510274',
        'role' => 'Project Manager',
        'photo' => 'assets/images/team/hail.jpeg',
        'delay' => 'delay-1'
    ],
    [
        'name' => 'Nureen Qhaleeda Binti Hammidi',
        'matric' => 'D032510106',
        'role' => 'Lead Systems Analyst',
        'photo' => 'assets/images/team/nureen.jpeg',
        'delay' => 'delay-2'
    ],
    [
        'name' => 'Nurin Sakinah Binti Norrizan',
        'matric' => 'D032510603',
        'role' => 'UI/UX Designer',
        'photo' => 'assets/images/team/nurin.jpeg',
        'delay' => 'delay-3'
    ],
    [
        'name' => 'Nur Erina Syasya Binti Muhammad Amin',
        'matric' => 'D032510221',
        'role' => 'Lead Full-Stack & DB Engineer',
        'photo' => 'assets/images/team/erina.jpeg',
        'delay' => 'delay-4'
    ],
    [
        'name' => 'Muhammad Adam Ammar Bin Zaidi',
        'matric' => 'D032510060',
        'role' => 'QA & DevOps Engineer',
        'photo' => 'assets/images/team/adam.jpeg',
        'delay' => 'delay-5'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us — MyLembu Melaka Cattle Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container py-5" style="max-width: 1100px;">
    <!-- Bahagian Hero / Pengenalan Utama -->
    <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm mb-5 reveal-on-scroll">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge-melaka mb-2 d-inline-block">● Serving Melaka Only • Single-Farm Verified</span>
                <h2 class="fw-bold text-dark mt-2">Direct From Our Local Farm in Melaka to Your Doorstep</h2>
                <p class="text-muted mt-3">
                    <strong>MyLembu: Cattle Market Access and Sales Management System</strong> is a dedicated digital platform built for <strong>Ladang Ternakan Lembu Tempatan</strong> in Melaka. We eliminate middleman markups by connecting buyers directly with verified local cattle for <strong>Qurban</strong>, <strong>Aqiqah</strong>, and commercial retail meat.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="index.php" class="btn btn-success px-4 fw-semibold">Browse Available Cattle</a>
                    <a href="#developer-team" class="btn btn-outline-dark px-4">Meet Our Developer Team ↓</a>
                </div>
            </div>
            <div class="col-lg-5">
                <img src="https://images.unsplash.com/photo-1500595046743-cd271d694d30?w=700" alt="MyLembu Farm Melaka" class="img-fluid rounded-4 shadow-sm" style="height: 270px; width: 100%; object-fit: cover;">
            </div>
        </div>
    </div>

    <!-- 3 Kad Kelebihan Utama -->
    <div class="row g-4 mb-5">
        <div class="col-md-4 reveal-on-scroll delay-1">
            <div class="bg-white p-4 rounded-3 border h-100 feature-card">
                <div class="badge bg-success-subtle text-success mb-2 px-3 py-2 fw-bold">01 • Transparent Specs</div>
                <h6 class="fw-bold">Verified Cattle Profiles</h6>
                <p class="small text-muted mb-0">
                    Every livestock listing includes its physical ear tag ID, breed, exact age in months, live body weight (kg), and daily feeding & health records.
                </p>
            </div>
        </div>
        <div class="col-md-4 reveal-on-scroll delay-2">
            <div class="bg-white p-4 rounded-3 border h-100 feature-card">
                <div class="badge bg-success-subtle text-success mb-2 px-3 py-2 fw-bold">02 • Fair Farm Pricing</div>
                <h6 class="fw-bold">Supporting SDG 1: No Poverty</h6>
                <p class="small text-muted mb-0">
                    By trading directly with smallholder farmers in Melaka, buyers enjoy honest farm-gate prices while local producers secure sustainable income.
                </p>
            </div>
        </div>
        <div class="col-md-4 reveal-on-scroll delay-3">
            <div class="bg-white p-4 rounded-3 border h-100 feature-card">
                <div class="badge bg-success-subtle text-success mb-2 px-3 py-2 fw-bold">03 • Flexible Fulfillment</div>
                <h6 class="fw-bold">In-House Delivery & Self-Pickup</h6>
                <p class="small text-muted mb-0">
                    Choose free Self-Pickup directly from our holding area in Jasin, Melaka, or opt for dedicated in-house farm transport across Melaka.
                </p>
            </div>
        </div>
    </div>

    <!-- Maklumat Lokasi Ladang & Cara Tempahan -->
    <div class="row g-4 mb-5 reveal-on-scroll">
        <div class="col-md-6">
            <div class="bg-white p-4 rounded-3 border h-100 feature-card">
                <h5 class="fw-bold mb-3">How Booking & Payment Works</h5>
                <ol class="small text-muted ps-3 mb-0 d-flex flex-column gap-2">
                    <li><strong>Select & Lock Cattle:</strong> Browse available cattle and submit a booking request. The livestock is locked (<em>Reserved</em>) exclusively for you for 48 hours.</li>
                    <li><strong>Manual Bank Transfer:</strong> Transfer the exact total to <strong>Maybank Islamic: 5642 8819 8921</strong> and upload your receipt slip.</li>
                    <li><strong>Verification & Delivery:</strong> Once our farm manager verifies your receipt, we prepare your cattle for Self-Pickup or In-House Farm Delivery.</li>
                </ol>
            </div>
        </div>
        <div class="col-md-6">
            <div class="bg-white p-4 rounded-3 border h-100 feature-card">
                <h5 class="fw-bold mb-3">Farm Location & Operating Hours</h5>
                <div class="bg-light p-3 rounded-3 small">
                    <p class="mb-2"><strong>Farm Name:</strong> MyLembu Agritech Livestock Enterprise</p>
                    <p class="mb-2"><strong>Location:</strong> Central Livestock Holding Area, Mukim Ayer Panas, Jasin, Melaka</p>
                    <p class="mb-2"><strong>Coverage Area:</strong> Alor Gajah • Jasin • Melaka Tengah</p>
                    <p class="mb-0"><strong>Viewing & Pickup Hours:</strong> Monday – Saturday, 8:00 AM – 5:00 PM</p>
                </div>
            </div>
        </div>
    </div>

    <!-- SEKSYEN WEBSITE DEVELOPER TEAM (Muncul dengan animasi apabila scroll down) -->
    <div id="developer-team" class="pt-4 border-top reveal-on-scroll">
        <div class="text-center mb-4">
            <span class="badge-melaka">UTeM • Section S3G1 • Group MyLembu</span>
            <h3 class="fw-bold mt-2 mb-1">Website Developer Team</h3>
            <p class="text-muted small">The engineering and design team behind MyLembu Cattle Market Access & Sales Management System.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($teamMembers as $member): 
                $fallbackAvatar = "https://ui-avatars.com/api/?name=" . urlencode($member['name']) . "&background=15803d&color=fff&size=200&bold=true";
            ?>
            <div class="col-sm-6 col-md-4 col-lg-4 reveal-on-scroll <?= $member['delay'] ?>">
                <div class="team-card h-100 d-flex flex-column align-items-center">
                    <img src="<?= htmlspecialchars($member['photo']) ?>" 
                         onerror="this.onerror=null; this.src='<?= $fallbackAvatar ?>';" 
                         alt="<?= htmlspecialchars($member['name']) ?>" 
                         class="team-avatar mb-3 shadow-sm">
                    <span class="badge bg-success-subtle text-success mb-2 px-3 py-1 fw-semibold"><?= htmlspecialchars($member['role']) ?></span>
                    <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($member['name']) ?></h6>
                    <span class="text-muted small fw-semibold"><?= htmlspecialchars($member['matric']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>