<?php
// Paparkan ralat sebenar jika ada (elak skrin putih kosong)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'sql104.infinityfree.com';
$dbname = 'if0_43579193_mylembu'; // Pastikan sama dengan nama penuh yang dicipta
$username = 'if0_43579193';
$password = 'mylembu1234';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<div style='padding:20px;font-family:sans-serif;color:#b91c1c;background:#fee2e2;border:1px solid #f87171;'>
            <strong>Database Connection Failed:</strong> " . htmlspecialchars($e->getMessage()) . "
         </div>");
}

// AUTO-EXPIRY ENGINE (BR-02 / FR-06): Tamatkan tempahan tidak berbayar melebihi 48 jam
$expireSql = "SELECT o.order_id, oi.cattle_id 
              FROM orders o 
              JOIN order_items oi ON o.order_id = oi.order_id 
              WHERE o.order_status = 'Pending' 
              AND o.payment_status = 'Pending' 
              AND o.created_at < NOW() - INTERVAL 48 HOUR";
$stmtExp = $pdo->query($expireSql);
$expiredOrders = $stmtExp->fetchAll(PDO::FETCH_ASSOC);

foreach ($expiredOrders as $exp) {
    $pdo->beginTransaction();
    $pdo->prepare("UPDATE orders SET order_status = 'Expired' WHERE order_id = ?")->execute([$exp['order_id']]);
    $pdo->prepare("UPDATE cattles SET status = 'Available' WHERE cattle_id = ?")->execute([$exp['cattle_id']]);
    $pdo->commit();
}

// Kawalan Akses Peranan (RBAC - BR-05)
function requireRole($allowedRoles) {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], (array)$allowedRoles)) {
        header("Location: login.php?error=unauthorized");
        exit();
    }
}
?>