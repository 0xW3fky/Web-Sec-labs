<?php
session_start();

if (!isset($_SESSION['level2_lastcomment'])) {
    $_SESSION['level2_lastcomment'] = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    $comment = $_POST['comment'];
// الفلتر: بيعمل encode لـ < > " بس سايب ' من غير تغيير
    $filtered = str_replace(
    ['<', '>', '"'],
    ['&lt;', '&gt;', '&quot;'] ,
        $comment
    );

    $_SESSION['level2_lastcomment'] = $filtered;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Level 2</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; رجوع</a>
        <h1>Challenge Level 2</h1>
        <p class="subtitle">اكتب تعليق - هيتحفظ كـ "آخر تعليق"</p>
        <form method="POST" action="level2.php">
            <textarea name="comment" placeholder="اكتب تعليقك هنا"></textarea>
            <button type="submit">إرسال</button>
        </form>

        <div class="comments">
            <h3>آخر تعليق:</h3>
            <input type="text" class="last-comment" value='<?= $_SESSION['level2_lastcomment'] ?>' readonly>
        </div>
    </div>
</body>
</html>