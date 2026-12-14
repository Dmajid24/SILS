<?php

if (!class_exists('App\Models\book') && class_exists('App\Models\Book')) {
    class_alias('App\Models\Book', 'App\Models\book');
}
// --------------------------

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 1. Perbaikan path folder maintenance
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// 2. Perbaikan path vendor autoload
require __DIR__.'/../vendor/autoload.php';

// 3. Perbaikan path bootstrap app
(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Request::capture());