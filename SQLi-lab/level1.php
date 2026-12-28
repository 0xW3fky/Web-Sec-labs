<?php
require 'config.php';

$id = $_GET['id'] ?? '';
$rows = [];
$error = '';

if ($id !== '') {
    $sql = "SELECT * FROM products WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        $error = mysqli_error($conn);
    } else {
        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Level 1 - SQLi Lab</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Challenge Level 1</h1>
        <p class="subtitle">No Filtering - Error-based SQLi</p>

        <form method="GET" action="level1.php">
            <input type="text" name="id" placeholder="Enter Product ID" value="<?= htmlspecialchars($id) ?>">
            <button type="submit">Search</button>
        </form>

        <?php if ($error): ?>
            <div class="error-box">
                <strong>SQL Error:</strong> <?= htmlspecialchars($error) ?>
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