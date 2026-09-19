<?php
require_once __DIR__ . '/autoload.php';

$name = $_GET['name'] ?? '';
$output = '';
$error = '';

// Security fix : blacklist blocks known-dangerous keywords
$blacklist = ['system', 'exec', 'shell_exec', 'passthru', '_self', 'popen'];
$filtered = str_ireplace($blacklist, '', $name);

if ($filtered !== '') {
    try {
        $loader = new Twig\Loader\ArrayLoader([]);
        $twig = new Twig\Environment($loader);

        $template = $twig->createTemplate("Hello  " . $filtered . "  Welcome to Level 2");
        $output = $template->render([]);
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Level 2 - SSTI Lab</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Challenge Level 2</h1>
        <p class="subtitle">اكتب اسمك عشان الموقع يرحب بيك</p>

        <form method="GET">
            <input type="text" name="name" placeholder=" write youre name here" value="<?= htmlspecialchars($name) ?>">
            <button type="submit">send</button>
        </form>

        <?php if ($output): ?>
            <div class="result"><?= $output ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <a href="index.php" class="back-link">⬅ رجوع للرئيسية</a>
    </div>
</body>
</html>
