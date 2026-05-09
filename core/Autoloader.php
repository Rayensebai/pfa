<?php
spl_autoload_register(function ($class) {
    $base = dirname(__DIR__) . '/';
    if (preg_match('#^App\\\\Controllers\\\\(.+)$#', $class, $m)) {
        $file = dirname(__DIR__) . '/app/controllers/' . str_replace('\\', '/', $m[1]) . '.php';
        if (file_exists($file)) return require $file;
    }
    if (preg_match('#^App\\\\Models\\\\(.+)$#', $class, $m)) {
        $file = dirname(__DIR__) . '/app/models/' . $m[1] . '.php';
        if (file_exists($file)) return require $file;
    }
    $file = $base . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) return require $file;
});