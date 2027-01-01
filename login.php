<?php
require_once 'config/db.php'; 

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'Admin') header("Location: admin_users.php");
    elseif ($_SESSION['role'] === 'Farmer') header("Location: farmer_dashboard.php");
    else header("Location: index.php");
    exit();
}

$error = '';
if (isset($_GET['error']) && $_GET['error'] === 'unauthorized') {
    $error = "Access denied. Please log in with an authorized account.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        if ($user['status'] !== 'Active') {
            $error = "Your account has been deactivated by the System Administrator.";
        } else {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'Admin') header("Location: admin_users.php");
            elseif ($user['role'] === 'Farmer') header("Location: farmer_dashboard.php");
            else header("Location: index.php");
            exit();
        }
    } else {
        $error = "Invalid email address or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login — MyLembu Melaka Cattle Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
<div class="bg-white p-4 rounded-4 border shadow-sm" style="max-width: 430px; width: 100%;">
    <div class="text-center mb-4">
        <a href="index.php" class="text-decoration-none"><h4 class="fw-bold text-success mb-1">🐄 MyLembu</h4></a>
        <span class="badge-melaka">Serving Melaka Only</span>
        <p class="text-muted small mt-2 mb-0">Sign in to access your portal</p>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger small py-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if(isset($_GET['registered'])): ?>
        <div class="alert alert-success small py-2">Registration successful! Please log in.</div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" name="login" class="btn btn-success w-100 fw-bold py-2">Sign In</button>
    </form>

    <div class="text-center mt-3 small">
        Don't have a buyer account? <a href="register.php" class="text-success fw-semibold text-decoration-none">Register here</a><br>
        <a href="index.php" class="text-muted text-decoration-none d-inline-block mt-2">← Back to Cattle Catalog</a>
    </div>

</div>
</body>
</html>
