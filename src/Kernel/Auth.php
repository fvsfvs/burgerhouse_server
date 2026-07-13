<?php

namespace App\Kernel;


class Auth
{
    public static $currentApp = null;

    public static function auth()
    {
        $headers = getallheaders();
        /*file_put_contents('log.log',(json_encode($headers)));
        exit;*/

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
}