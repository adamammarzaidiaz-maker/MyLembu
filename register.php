<?php
require_once 'config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone_no = trim($_POST['phone_no']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $check = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "Email is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, phone_no, role, status) VALUES (?, ?, ?, ?, 'Buyer', 'Active')");
            $stmt->execute([$full_name, $email, $hash, $phone_no]);
            header("Location: login.php?registered=1");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Buyer Account — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">
<div class="bg-white p-4 rounded-4 border shadow-sm" style="max-width: 450px; width: 100%;">
    <div class="text-center mb-4">
        <a href="index.php" class="text-decoration-none"><h4 class="fw-bold text-success mb-1">🐄 MyLembu</h4></a>
        <p class="text-muted small mb-0">Create a Livestock Buyer Account</p>
    </div>

    <?php if($error): ?>
        <div class="alert alert-danger small py-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">Full Name *</label>
            <input type="text" name="full_name" class="form-control" placeholder="Ahmad Razak" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Email Address *</label>
            <input type="email" name="email" class="form-control" placeholder="buyer@example.com" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-bold">Phone Number (WhatsApp/Call) *</label>
            <input type="text" name="phone_no" class="form-control" placeholder="012-3456789" required>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-6">
                <label class="form-label small fw-bold">Password *</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-6">
                <label class="form-label small fw-bold">Confirm Password *</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
        </div>
        <button type="submit" name="register" class="btn btn-success w-100 fw-bold py-2">Create Buyer Account</button>
    </form>

    <div class="text-center mt-3 small">
        Already have an account? <a href="login.php" class="text-success fw-semibold text-decoration-none">Sign in</a>
    </div>
</div>
</body>
</html>