<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine the base path of the Laravel application.
// Supports both DirectAdmin/cPanel structure (sibling `laravel` folder) and standard structure.
if (file_exists(__DIR__ . '/../laravel/vendor/autoload.php')) {
    $basePath = dirname(__DIR__) . '/laravel';
} elseif (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    $basePath = dirname(__DIR__);
} else {
    http_response_code(500);
    header('Content-Type: text/plain');
    echo "Fatal Error: Unable to locate Laravel vendor/autoload.php.\n";
    echo "DirectAdmin Structure Expected: 'domains/naathnuerassembly.com/laravel/vendor/autoload.php'\n";
    echo "Current directory: " . __DIR__ . "\n";
    exit(1);
}

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $basePath . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $basePath . '/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $basePath . '/bootstrap/app.php';

// Set public path to this directory (crucial for DirectAdmin public_html / public separation)
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
