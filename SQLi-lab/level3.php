<?php
require 'config.php';

$id = $_GET['id'] ?? '';
$rows = [];
$message = '';

if ($id !== '') {
    $id = mysqli_real_escape_string($conn, $id);
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $message = "No matching product found.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Level 3 - SQLi Lab</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Challenge Level 3</h1>
        <p class="subtitle">Blind SQLi - No Errors, No Hints</p>

        <form method="GET" action="level3.php">
            <input type="text" name="id" placeholder="Enter Product ID" value="<?= htmlspecialchars($id) ?>">
            <button type="submit">Search</button>
        </form>

        <?php if ($message): ?>
            <div class="error-box">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($rows)): ?>
            <table class="results-table">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Description</th>
                </tr>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['price']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <a href="index.php" class="back-link">← Back to levels</a>
    </div>
</body>
</html>