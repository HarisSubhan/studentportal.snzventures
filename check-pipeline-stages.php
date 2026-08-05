<?php

// Check what's actually in the database
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Checking Pipeline Stages in Database...\n\n";

$pipelines = DB::table('lead_pipelines')->get();

foreach ($pipelines as $pipeline) {
    echo "Pipeline ID: {$pipeline->id}\n";
    echo "Pipeline Name: {$pipeline->name}\n";
    echo "Is Default: " . ($pipeline->is_default ? 'Yes' : 'No') . "\n\n";
    
    $stages = DB::table('lead_pipeline_stages')
        ->where('lead_pipeline_id', $pipeline->id)
        ->orderBy('sort_order')
        ->get();
    
    echo "Stages:\n";
    foreach ($stages as $stage) {
        echo "  ID: {$stage->id} | Code: {$stage->code} | Name: {$stage->name} | Sort: {$stage->sort_order}\n";
    }
    echo "\n";
}

echo "✅ Database check complete!\n";
echo "If the stage names shown here are correct, then the PipelineHelper will return these values.\n";