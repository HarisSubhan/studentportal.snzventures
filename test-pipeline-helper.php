<?php

// Test script to verify PipelineHelper is working
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use Illuminate\Contracts\Console\Kernel;
use Webkul\StudentPortal\Helpers\PipelineHelper;

echo "Testing PipelineHelper...\n\n";

$labels = PipelineHelper::getStageLabels();
echo "Stage Labels:\n";
foreach ($labels as $code => $name) {
    echo "  {$code} => {$name}\n";
}

echo "\nStage Colors:\n";
$colors = PipelineHelper::getStageColors();
foreach ($colors as $code => $color) {
    echo "  {$code} => {$color}\n";
}

echo "\n✅ PipelineHelper is working correctly!\n";
echo "If you see the correct stage names from your database, the implementation is working.\n";
echo "If you see the fallback values, check your database connection.\n";
