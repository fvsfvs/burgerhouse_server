<?php

namespace App\Kernel;

class Log
{
    private static string $path;

    public static function write(string $message): void
    {
        self::$path = Config::get('logPath');
        $dir = self::$path . DIRECTORY_SEPARATOR . date('Y') . DIRECTORY_SEPARATOR . date('m')
            . DIRECTORY_SEPARATOR;

        if (!is_dir($dir)) {
            file_put_contents('log.log', mkdir($dir) . "\n", FILE_APPEND);
        }

        $time = date('Y-m-d H:i:s');

        file_put_contents($dir . date('d') . '.log', "$time $message" . PHP_EOL, FILE_APPEND);
    }
}