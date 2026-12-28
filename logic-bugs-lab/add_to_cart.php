<?php
require 'config.php';

$productId = $_POST['product_id'] ?? null;
$price     = $_POST['price'] ?? null;      // بيثق في السعر اللي جاي من الكلاينت
$quantity  = $_POST['quantity'] ?? 1;      //مفيش تحقق أن رقم موجب

if (!$productId || !$price) {
    die('Missing parameters');
}

$stmt = $pdo->prepare('INSERT INTO cart (session_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
$stmt->execute([getSessionId(), $productId, $quantity, $price]);
header('Location: cart.php');
exit;