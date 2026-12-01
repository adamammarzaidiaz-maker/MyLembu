<?php
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? '';
?>
<nav class="navbar navbar-expand-lg navbar-mylembu sticky-top">
    <div class="container-fluid">
        <!-- Logo Kiri (Sama untuk semua role) -->
        <a class="navbar-brand fw-bold text-success d-flex align-items-center gap-2" href="<?= $role === 'Farmer' ? 'farmer_dashboard.php' : ($role === 'Admin' ? 'admin_users.php' : 'index.php') ?>">
            <span>🐄 MyLembu</span>
            <span class="badge-melaka">Serving Melaka Only</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Tengah Mengikut Peranan (RBAC) -->
        <div class="collapse navbar-collapse justify-content-center" id="mainNav">
            <ul class="navbar-nav gap-3">
                <?php if ($role === 'Farmer'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'farmer_dashboard.php' ? 'active fw-bold text-success' : '' ?>" href="farmer_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'farmer_cattle.php' ? 'active fw-bold text-success' : '' ?>" href="farmer_cattle.php">Cattle Management</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'farmer_bookings.php' ? 'active fw-bold text-success' : '' ?>" href="farmer_bookings.php">Bookings & Payments</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'index.php' ? 'active fw-bold text-success' : '' ?>" href="index.php">Public Catalog</a>
                    </li>
                <?php elseif ($role === 'Admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'admin_users.php' ? 'active fw-bold text-success' : '' ?>" href="admin_users.php">User Management</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'index.php' ? 'active fw-bold text-success' : '' ?>" href="index.php">Public Catalog</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'about.php' ? 'active fw-bold text-success' : '' ?>" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'index.php' ? 'active fw-bold text-success' : '' ?>" href="index.php">Browse Cattle</a>
                    </li>
                    <?php if ($role === 'Buyer'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= in_array($current_page, ['my_bookings.php', 'booking_tracker.php']) ? 'active fw-bold text-success' : '' ?>" href="my_bookings.php">My Bookings</a>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Kumpulan Kanan: Dark Mode + Nama + Logout (Sebiji Skrin Buyer) -->
        <div class="d-flex align-items-center gap-2">
            <button type="button" id="themeToggle" class="btn btn-sm btn-outline-secondary rounded-pill px-3" title="Switch Theme">
                🌙 Dark
            </button>

            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="small fw-semibold d-none d-sm-inline"><?= htmlspecialchars($_SESSION['full_name']) ?> (<?= $role ?>)</span>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-sm btn-success px-3">Buyer Account / Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>