<?php
require_once 'config/db.php';
requireRole('Admin');

if (isset($_GET['toggle_id'])) {
    $uid = (int)$_GET['toggle_id'];
    if ($uid !== $_SESSION['user_id']) {
        $pdo->prepare("UPDATE users SET status = IF(status='Active', 'Inactive', 'Active') WHERE user_id = ?")->execute([$uid]);
    }
    header("Location: admin_users.php?updated=1");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    $uid = (int)$_POST['user_id'];
    $new_role = $_POST['role'];
    if ($uid !== $_SESSION['user_id'] && in_array($new_role, ['Admin', 'Farmer', 'Buyer'])) {
        $pdo->prepare("UPDATE users SET role = ? WHERE user_id = ?")->execute([$new_role, $uid]);
    }
    header("Location: admin_users.php?updated=1");
    exit();
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Admin Portal — MyLembu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="mb-4">
        <h3 class="fw-bold mb-1">System User & Access Management</h3>
        <p class="text-muted small mb-0">Manage user accounts, role assignments, and system access status.</p>
    </div>

    <?php if(isset($_GET['updated'])): ?>
        <div class="alert alert-success py-2 small">User account privileges updated successfully.</div>
    <?php endif; ?>

    <div class="bg-white rounded-3 border overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>FULL NAME & PHONE</th>
                        <th>EMAIL</th>
                        <th>ROLE ASSIGNMENT</th>
                        <th>ACCOUNT STATUS</th>
                        <th>ACCESS CONTROL</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <tr>
                        <td class="fw-bold">#<?= $u['user_id'] ?></td>
                        <td><strong><?= htmlspecialchars($u['full_name']) ?></strong><br><span class="text-muted"><?= htmlspecialchars($u['phone_no']) ?></span></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <form method="POST" class="d-flex gap-1">
                                <input type="hidden" name="user_id" value="<?= $u['user_id'] ?>">
                                <select name="role" class="form-select form-select-sm" style="width: 110px;" <?= $u['user_id'] == $_SESSION['user_id'] ? 'disabled' : '' ?>>
                                    <?php foreach(['Admin', 'Farmer', 'Buyer'] as $r): ?>
                                        <option value="<?= $r ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= $r ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if($u['user_id'] != $_SESSION['user_id']): ?>
                                    <button type="submit" name="change_role" class="btn btn-sm btn-outline-primary">Save</button>
                                <?php endif; ?>
                            </form>
                        </td>
                        <td>
                            <span class="badge <?= $u['status'] === 'Active' ? 'bg-success' : 'bg-danger' ?>">
                                ● <?= $u['status'] ?>
                            </span>
                        </td>
                        <td>
                            <?php if($u['user_id'] != $_SESSION['user_id']): ?>
                                <a href="admin_users.php?toggle_id=<?= $u['user_id'] ?>" class="btn btn-sm <?= $u['status'] === 'Active' ? 'btn-outline-danger' : 'btn-outline-success' ?>">
                                    <?= $u['status'] === 'Active' ? 'Deactivate' : 'Activate' ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Current Session</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>