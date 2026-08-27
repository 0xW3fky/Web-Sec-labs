<?php
session_start();

if (!isset($_SESSION['level1_comments'])) {
    $_SESSION['level1_comments'] = [];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $comment = $_POST['comment'];

    // The filter : singlePass replace مش recursive
    $patterns = ['<script', '</script', 'onerror', 'onload', 'onclick',
                'onmouseover', 'onfocus', 'javascript:'];
    $filtered = str_ireplace($patterns, '', $comment);

    $_SESSION['level1_comments'][] = $filtered;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Level 1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; رجوع</a>
        <h1>Challenge Level 1</h1>
        <p class="subtitle">اكتب تعليق</p>

        <form method="POST" action="level1.php">
            <textarea name="comment" placeholder="اكتب تعليقك هنا"></textarea>
            <button type="submit">إرسال</button>
        </form>

        <div class="comments">
            <h3>التعليقات:</h3>
            <?php foreach ($_SESSION['level1_comments'] as $c): ?>
                <div class="comment"><?= $c ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
