<?php
require 'config.php';
// copoun code is SAVE10
$code = $_POST['code'] ?? '';
$sessionId = getSessionId();

$stmt = $pdo->prepare('SELECT * FROM coupons WHERE code = ?');
$stmt->execute([$code]);
$coupon = $stmt->fetch(PDO::FETCH_ASSOC);

if ($coupon) {
    //  مفيش تحقق: هل ده مطبق قبل كده على نفس السيشن
    $insert = $pdo->prepare('INSERT INTO applied_coupons (session_id, coupon_id) VALUES (?, ?)');
    $insert->execute([$sessionId, $coupon['id']]);
}
header('Location: cart.php');
exit;