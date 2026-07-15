<?php

use App\Kernel\Auth;
use App\Kernel\Config;

date_default_timezone_set('Europe/Samara');
require_once (__DIR__ . '/router.php');

$baseConfig = include_once (__DIR__ . '/config.php');

foreach ($baseConfig as $name => $value) {
    Config::set($name, $value);
}

$app = Auth::getApp();

if (!$app) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Необходима авторизация']);
    exit;
}


$router = new Router($app);
echo json_encode($router->route());