<?php
require_once 'config/db.php';
requireRole('Buyer');

$order_id = (int)($_GET['order_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = ? AND buyer_id = ?");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found.");
}

// Sekat pembayaran sekiranya pesanan sudah dibatalkan atau sudah dibayar
if ($order['order_status'] === 'Cancelled' || $order['payment_status'] === 'Paid') {
    header("Location: my_bookings.php");
    exit();
}

$stripe_secret_key = 'sk_test_51UhtYA2O9SVljlRqiQOzEEqSpiRRX9JUPyoc5fh1YW5kCkbrZJh7utW4oAOPhA1F2C8NNrglrcsPMjUhRehwRMDX002WZsUxqt';

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$base_url = rtrim($protocol . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']), '/\\');

$success_url = $base_url . "/stripe_success.php?order_id=" . $order_id . "&session_id={CHECKOUT_SESSION_ID}";
$cancel_url  = $base_url . "/order_details.php?order_id=" . $order_id;

$amount_cents = (int)round($order['total_amount'] * 100);

$postFields = http_build_query([
    'mode' => 'payment',
    'success_url' => $success_url,
    'cancel_url' => $cancel_url,
    'line_items[0][price_data][currency]' => 'myr',
    'line_items[0][price_data][product_data][name]' => 'MyLembu Order ' . $order['order_ref'],
    'line_items[0][price_data][unit_amount]' => $amount_cents,
    'line_items[0][quantity]' => 1,
    'metadata[order_id]' => $order_id
]);

$ch = curl_init('https://api.stripe.com/v1/checkout/sessions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
curl_setopt($ch, CURLOPT_USERPWD, $stripe_secret_key . ':');

$response = curl_exec($ch);
$curlErr = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$session = json_decode($response, true);

if ($httpCode === 200 && !empty($session['url'])) {
    header("Location: " . $session['url']);
    exit();
} else {
    $errMsg = $session['error']['message'] ?? $curlErr ?? 'Unable to connect to Stripe API.';
    die("Stripe Error (HTTP $httpCode): " . htmlspecialchars($errMsg) . " — <a href='order_details.php?order_id=$order_id'>Back to Order</a>");
}
?>