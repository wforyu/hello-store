<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Matikan deteksi agent AI (laravel/pao) di shared hosting.
// Pao di-load saat Composer autoload lalu memanggil AgentDetector::detect(),
// yang mengecek file_exists('/opt/.devin'). Di InfinityFree path itu kena
// open_basedir dan memunculkan warning di response. Harus diset SEBELUM
// autoload karena .env belum terbaca pada tahap ini.
$_SERVER['PAO_DISABLE'] = '1';

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
