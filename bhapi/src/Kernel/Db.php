<?php

namespace App\Kernel;

use PDO;

class Db
{
    private static ?PDO $db = null;
    /*private const DB_HOST = 'localhost';
    private const DB_NAME = 'u0513454_burgerhouse';
    private const DB_USER = 'root';
    private const DB_PASS = '';*/

    static function instance(): PDO|null
    {
        if (self::$db === null) {
            $dbName = Config::get('dbName');
            $dbHost = Config::get('dbHost');
            $dbUser = Config::get('dbUser');
            $dbPass = Config::get('dbPass');

            self::$db = new PDO("mysql:host=" . $dbHost . ";dbname=" . $dbName, $dbUser, $dbPass,
                [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);

            self::$db->exec('SET NAMES UTF8');
        }

        return self::$db;
    }

    static function query($sql, $params = [])
    {
        $db = self::instance();
        $query = $db->prepare($sql);
        $query->execute($params);
        return $query;
    }

    public static function lastInsertId(): string
    {
        return self::instance()->lastInsertId();
    }

}