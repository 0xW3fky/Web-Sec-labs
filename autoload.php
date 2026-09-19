<?php
spl_autoload_register(function ($class) {
    $prefix = 'Twig\\';
    $base_dir = __DIR__ . '/vendor/twig/twig/src/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
if (!function_exists('trigger_deprecation')) {
    function trigger_deprecation(string $package, string $version, string $message, ...$args): void {
    }
}
});
