<?php
$query = isset($_GET['q']) ? $_GET['q'] : '';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Level 3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">&larr; رجوع</a>
        <h1>Challenge Level 3</h1>
        <p class="subtitle">ابحث عن أي حاجة:</p>

        <form method="GET" action="level3.php" class="search-form">
            <input type="text" name="q" placeholder="اكتب كلمة البحث..." value="<?= htmlspecialchars($query) ?>">
            <button type="submit">بحث</button>
        </form>

        <div id="output" class="comments"></div>

        <script>
        function sanitize(input) {
            // Blacklist شامل للـ tags الخطيرة المعروفة
            var dangerousTags = [
                'script', 'img', 'iframe', 'object', 'embed',
                'body', 'input', 'form', 'video', 'audio',
                'link', 'meta', 'style', 'button', 'select',
                'textarea', 'frame', 'frameset', 'applet', 'base',
                'marquee', 'details', 'table', 'a', 'source',
                'track', 'param', 'map', 'area'
            ];

            // Blacklist للـ event handlers الاشهر
            var dangerousEvents = [
                'onerror', 'onclick', 'onmouseover', 'onmouseout',
                'onmouseenter', 'onmouseleave', 'onfocus', 'onblur',
                'onchange', 'oninput', 'onsubmit', 'onkeydown', 'onkeyup',
                'onkeypress', 'onwheel', 'ondrag', 'ondrop', 'onscroll',
                'onresize', 'onanimationstart', 'onpointerenter', 'ontoggle',
                'onbegin'
            ];
            var tagPattern = new RegExp('<\\/?(' + dangerousTags.join('|') + ')[^>]*>', 'gi');
            var eventPattern = new RegExp('\\b(' + dangerousEvents.join('|') + ')\\s*=\\s*("[^"]*"|\'[^\']*\'|[^\\s>]*)', 'gi');
            var result = input.replace(tagPattern, '');
            result = result.replace(eventPattern, '');
            return result;
        }
        var rawQuery = <?= json_encode($query) ?>;
        if (rawQuery) {
            var clean = sanitize(rawQuery);
            document.getElementById('output').innerHTML = 'نتائج البحث عن: ' + clean;
        }
        </script>
    </div>
</body>
</html>