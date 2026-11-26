<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Mode maintenance (jika sedang aktif)
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Memuat autoloader Composer
require __DIR__.'/../vendor/autoload.php';

// Menjalankan aplikasi Laravel untuk setiap request web
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());
