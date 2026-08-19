<?php
require 'config.php';

$products = $pdo->query('SELECT * FROM products')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Logic Bugs Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Logic Bugs Store</h1>
        <a href="cart.php" class="cart-link"> View Cart</a>
    </header>

    <main class="products-grid">
        <?php foreach ($products as $p): ?>
        <div class="product-card">
            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <p class="desc"><?= htmlspecialchars($p['description']) ?></p>
            <p class="price">$<?= number_format($p['price'], 2) ?></p>

            <form action="add_to_cart.php" method="POST">
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                <input type="hidden" name="price" value="<?= $p['price'] ?>">
                <label>Qty:
                    <input type="number" name="quantity" value="1" min="1">
                </label>
                <button type="submit">Add to Cart</button>
            </form>
        </div>
        <?php endforeach; ?>
    </main>
</body>
</html>