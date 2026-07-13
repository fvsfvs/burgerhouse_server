<?php

use App\Kernel\Db;

require_once ('src/Kernel/Db.php');

$branches = Db::query('SELECT id, name FROM branches')->fetchAll();

$expired = date('Y-m-d H:i:s', time() + 315360000);
foreach ($branches as $branch) {
    $token = bin2hex(random_bytes(32));
    $hash = hash('sha256', $token);

    echo $branch['name'] . ": " . $token . ", hash: " . $hash . "\n";
    Db::query('INSERT INTO apps (name, expired_at, branch_id, role_id, token) 
        VALUES (?, ?, ?, ?, ?)',
        [$branch['name'], $expired, $branch['id'], 1, $hash]
    );
}