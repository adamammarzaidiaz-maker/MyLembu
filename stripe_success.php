<?php
require_once 'config/db.php';
requireRole('Buyer');

$order_id = (int)($_GET['order_id'] ?? 0);
$session_id = trim($_GET['session_id'] ?? '');
$stripe_secret_key = 'sk_test_51UhtYA2O9SVljlRqiQOzEEqSpiRRX9JUPyoc5fh1YW5kCkbrZJh7utW4oAOPhA1F2C8NNrglrcsPMjUhRehwRMDX002WZsUxqt';

if ($order_id > 0 && !empty($session_id)) {
    $ch = curl_init('https://api.stripe.com/v1/checkout/sessions/' . urlencode($session_id));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $stripe_secret_key . ':');
    $response = curl_exec($ch);
    curl_close($ch);

    $session = json_decode($response, true);
    if (($session['payment_status'] ?? '') === 'paid') {
        $upd = $pdo->prepare("UPDATE orders SET payment_status = 'Paid', order_status = 'Confirmed' WHERE order_id = ? AND buyer_id = ?");
        $upd->execute([$order_id, $_SESSION['user_id']]);
    }
}

header("Location: order_details.php?order_id=" . $order_id . "&paid=1");
exit();
?>