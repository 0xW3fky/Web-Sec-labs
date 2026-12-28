<?php
require 'config.php';

$sessionId = getSessionId();
$total = $_SESSION['cart_total'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM orders WHERE session_id = ? AND status = 'pending' ORDER BY id DESC LIMIT 1");
 $stmt->execute([$sessionId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    $insert = $pdo->prepare("INSERT INTO orders (session_id, total, status) VALUES (?, ?, 'pending')");
    $insert->execute([$sessionId, $total]);
    $orderId = $pdo->lastInsertId();
} else {
    $orderId = $order['id'];
}

$_SESSION['order_id'] = $orderId;
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Checkout</h1>
    </header>

    <main class="checkout-page">
        <p>Order #<?= $orderId ?></p>
        <p class="total">Total to pay: $<?= number_format($total, 2) ?></p>

        <a href="payment.php" class="checkout-btn">Proceed to Payment</a>
    </main>
</body>
</html>