<?php
error_reporting(E_ALL);

$baseDir = "bhapi";

ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('error_log', $baseDir . '/php.log');

require_once ($baseDir . '/autoload.php');
require_once ($baseDir . '/init.php');