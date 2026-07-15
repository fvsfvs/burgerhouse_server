<?php

spl_autoload_register(function ($className) {
    if (strpos($className, 'App\\') === 0) {
        $baseDir = __DIR__ . '/src/';
        $className = substr($className, 4); // убрать "App\"
    } else {
        $baseDir = __DIR__ . '/vendor/';
    }

    $file = $baseDir . str_replace('\\', '/', $className) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});
