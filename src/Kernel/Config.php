<?php

namespace App\Kernel;

class Config
{
    private static array $storage = [];

    public static function get($key)
    {
        return self::$storage[$key] ?? null;
    }

    public static function set(string $key, mixed $value): void
    {
        self::$storage[$key] = $value;
    }
}