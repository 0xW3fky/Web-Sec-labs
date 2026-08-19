<?php
require 'config.php';

$sessionId = getSessionId();

$stmt = $pdo->prepare('
    SELECT cart.id, cart.quantity, cart.price, products.name
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.session_id = ?
');
$stmt->execute([$sessionId]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$subtotal = 0;
foreach ($items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}

$couponStmt = $pdo->prepare('
    SELECT coupons.code, coupons.discount_percent
    FROM applied_coupons
    JOIN coupons ON applied_coupons.coupon_id = coupons.id
    WHERE applied_coupons.session_id = ?
');
$couponStmt->execute([$sessionId]);
$appliedCoupons = $couponStmt->fetchAll(PDO::FETCH_ASSOC);

$totalDiscountPercent = 0;
foreach ($appliedCoupons as $ac) {
    $totalDiscountPercent += $ac['discount_percent'];
}

$discount = $subtotal * ($totalDiscountPercent / 100);
$total = $subtotal - $discount; 

$_SESSION['cart_total'] = $total;
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Your Cart</h1>
        <a href="index.php">← Back to Store</a>
    </header>

    <main class="cart-page">
        <?php if (empty($items)): ?>
            <p>Cart is empty.</p>
        <?php else: ?>
            <table class="cart-table">
                <tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>$<?= number_format($item['price'], 2) ?></td>
                    <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>

            <div class="cart-summary">
                <p>Subtotal: $<?= number_format($subtotal, 2) ?></p>
                <?php if ($appliedCoupons): ?>
                    <p class="discount">
                        Coupons applied: <?= count($appliedCoupons) ?>×
                        (Total discount: <?= $totalDiscountPercent ?>%) = -$<?= number_format($discount, 2) ?>
                    </p>
                <?php endif; ?>
                <p class="total">Total: $<?= number_format($total, 2) ?></p>
            </div>

            <form action="apply_coupon.php" method="POST" class="coupon-form">
                <input type="text" name="code" placeholder="Coupon code">
                <button type="submit">Apply Coupon</button>
            </form>

            <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        <?php endif; ?>
    </main>
</body>
</html>