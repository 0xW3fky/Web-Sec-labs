<?php
require_once __DIR__ . '/autoload.php';

use Twig\Sandbox\SecurityPolicy;
use Twig\Sandbox\SecurityError;
use Twig\Extension\SandboxExtension;

$name = $_GET['name'] ?? '';
$output = '';
$error = '';

if ($name !== '') {
    try {
    $loader = new Twig\Loader\ArrayLoader([]);
    $twig = new Twig\Environment($loader);
    $twig->addFunction(new \Twig\TwigFunction('shell_exec', 'shell_exec'));

    $tags = ['if', 'for'];
    $filters = ['upper', 'lower', 'join', 'escape', 'e'];
    $methods = [];
    $properties = [];
    $functions = ['range', 'shell_exec'];
    // Mistake: developer allowed (shell_exec) thinking it's needed
    // for a system status feature elsewhere forgot to remove it
    $policy = new SecurityPolicy($tags, $filters, $methods, $properties, $functions);
    $sandbox = new SandboxExtension($policy, true);
    $twig->addExtension($sandbox);

        $template = $twig->createTemplate("Hello " . $name . " Welcome to Level 3");
        $output = $template->render([]);
    } catch (SecurityError $e) {
        $error = "Security policy violation: blocked by sandbox.";
    } catch (Exception $e) {
        $error = "Error rendering template.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Level 3 - SSTI Lab</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Challenge Level 3</h1>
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
