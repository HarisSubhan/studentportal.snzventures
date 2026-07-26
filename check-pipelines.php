<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Current Pipelines and Stages\n";
echo "=============================\n\n";

try {
    $pipelines = DB::table('lead_pipelines')->get();
    
    foreach ($pipelines as $p) {
        echo "Pipeline ID: {$p->id}\n";
        echo "Name: {$p->name}\n";
        
        $stages = DB::table('lead_pipeline_stages')
            ->where('lead_pipeline_id', $p->id)
            ->orderBy('sort_order')
            ->get();
        
        echo "Stages:\n";
        foreach ($stages as $s) {
            echo "  - {$s->name} (Code: {$s->code}, Sort: {$s->sort_order})\n";
        }
        echo "\n";
    }
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}