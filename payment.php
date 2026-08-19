<?php
require 'config.php';

$sessionId = getSessionId();
$orderId = $_SESSION['order_id'] ?? null;

if (!$orderId) {
    die('No active order Please checkout first');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $update = $pdo->prepare("UPDATE orders SET status = 'paid' WHERE id = ? AND session_id = ?");
    $update->execute([$orderId, $sessionId]);

    header('Location: confirm.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND session_id = ?');
$stmt->execute([$orderId, $sessionId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Payment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Payment</h1>
    </header>

    <main class="payment-page">
        <p>Order #<?= $order['id'] ?> — Total: $<?= number_format($order['total'], 2) ?></p>

        <form method="POST">
            <label>Card Number: <input type="text" placeholder="4242 4242 4242 4242" required></label>
            <label>Expiry: <input type="text" placeholder="MM/YY" required></label>
            <label>CVV: <input type="text" placeholder="123" required></label>
            <button type="submit">Pay Now</button>
        </form>
    </main>
</body>
</html>