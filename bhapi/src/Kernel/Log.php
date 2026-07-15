<?php

namespace App\Kernel;

class Log
{
    private static string $path;

    public static function write(string $message): void
    {
        self::$path = Config::get('logPath');
        $dir = self::$path . DIRECTORY_SEPARATOR . date('Y') . DIRECTORY_SEPARATOR . date('m');

        if (!is_dir(self::$path)) {
            mkdir(self::$path);
        }

        if (!is_dir(self::$path . DIRECTORY_SEPARATOR . date('Y'))) {
            mkdir(self::$path . DIRECTORY_SEPARATOR . date('Y'));
        }

        if (!is_dir($dir)) {
            mkdir($dir);
        }

        $time = date('Y-m-d H:i:s');

        file_put_contents($dir . DIRECTORY_SEPARATOR . date('d') . '.log', "$time $message"
            . PHP_EOL, FILE_APPEND);
    }

}