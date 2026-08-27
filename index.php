<?php
session_start();
// لما نرجع للـ home  نمسح كل session data بتاعة أي level كنا فيه
unset($_SESSION['level1_comments']);
unset($_SESSION['level2_comments']);
unset($_SESSION['level3_comments']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>XSS Lab</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>XSS Lab</h1>
        <p class="subtitle">اختار مستوى الصعوبة</p>
        <div class="levels">
            <a href="level1.php" class="level-btn level-1">Challenge Level 1 </a>
            <a href="level2.php" class="level-btn level-2">Challenge Level 2 </a>
            <a href="level3.php" class="level-btn level-3">Challenge Level 3 </a>
        </div>
    </div>
</body>
</html>