<?php

namespace App\Kernel;


class Auth
{
    private static $currentApp = null;

    public static function auth()
    {
        $ip = getenv('REMOTE_ADDR');

        if(self::isBanned($ip)) {
            return null;
        }

        $headers = getallheaders();

        $token = $headers['Authorization'] ?? '';

        if (str_starts_with($token, 'Bearer ')) {
            $token = substr($token, 7);
        }

        $tokenHash = hash('sha256', $token);
        $stmt = DB::query(
            "SELECT a.id, a.branch_id, a.name, a.role_id, r.name role_name
            FROM apps a INNER JOIN roles r ON a.role_id = r.id
            WHERE a.token = ?
            AND a.expired_at > NOW()
            LIMIT 1",
            [$tokenHash]
        );

        self::$currentApp = $stmt->fetch();

        if (!self::$currentApp) {
            self::saveUnauthorized($ip);
        }

        return self::$currentApp;
    }

    public static function getRoles()
    {
        $rolesRaw = DB::query('SELECT id, name FROM roles')->fetchAll();

        foreach ($rolesRaw as $roleRaw) {
            $roles[$roleRaw['id']] = $roleRaw['name'];
        }

        return $roles;
    }

    public static function getApp()
    {
        if (!self::$currentApp) {
            self::$currentApp = self::auth();
        }

        return self::$currentApp;
    }

    private static function saveUnauthorized($ip)
    {
        Db::query('INSERT INTO unauthorized (ip) VALUES(?)', [$ip]);
    }

    private static function setBan($ip)
    {
        $unauthorizedAttempts = Config::get('unauthorizedAttempts');
        $unauthorizedAttemptsPeriod = Config::get('unauthorizedAttemptsPeriod');

        $beginTime = time() - $unauthorizedAttemptsPeriod;

        $unAuthCount = Db::query('SELECT COUNT(*) c FROM unauthorized WHERE ip = ? AND created_at > ?',
            [$ip, $beginTime]
        )->fetchColumn();

        if($unAuthCount >= $unauthorizedAttempts) {
            $expiredAt = time() + Config::get('banPeriod');
            Db::query('INSERT INTO bans (ip, expired_at) VALUES (?, ?)', [$ip, $expiredAt]);
        }
    }

    private static function isBanned($ip)
    {
        $banExpired = Db::query('SELECT expired_at FROM bans WHERE ip = ? ORDER BY expired_at DESC LIMIT 1',
            [$ip])->fetchColumn();

        if($banExpired || $banExpired < time()) {
            return false;
        }

        return true;
    }
}