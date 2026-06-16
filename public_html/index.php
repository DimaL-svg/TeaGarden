<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// На один рівень назад (всього дві крапки)
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Підключаємо автолоад (просто крок назад у корінь проєкту)
require __DIR__.'/../vendor/autoload.php';

// Підключаємо bootstrap
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());