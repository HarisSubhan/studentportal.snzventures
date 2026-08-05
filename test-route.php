<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

echo 'Testing Route...'.PHP_EOL;
echo '================'.PHP_EOL;

// Check if route exists
$route = Route::getRoutes()->match(
    Request::create('/admin/leads/1/student-documents/2/download', 'GET')
);

echo 'Route Found: '.$route->getName().PHP_EOL;
echo 'Action: '.$route->getActionName().PHP_EOL;
echo 'URI: '.$route->uri().PHP_EOL;
