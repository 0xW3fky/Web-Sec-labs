<?php
require 'config.php';

$sessionId = getSessionId();
$orderId = $_SESSION['order_id'] ?? null;

if (!$orderId) {
    die('No active order.');
}

//مفيش تحقق ان stats الحالية = 'paid' قبل التحديث
$update = $pdo->prepare("UPDATE orders SET status = 'completed' WHERE id = ? AND session_id = ?");
$update->execute([$orderId, $sessionId]);

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND session_id = ?');
$stmt->execute([$orderId, $sessionId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>✅ Order Confirmed</h1>
    </header>

    <main class="confirm-page">
        <p>Order #<?= $order['id'] ?></p>
        <p>Status: <strong><?= htmlspecialchars($order['status']) ?></strong></p>
        <p>Total: $<?= number_format($order['total'], 2) ?></p>
        <a href="index.php">← Back to Store</a>
    </main>
</body>
</html>