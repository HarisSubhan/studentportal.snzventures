<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Updating Pipeline Stages\n";
echo "=========================\n\n";

try {
    // Update existing stage names
    $updates = [
        'new' => 'New',
        'follow-up' => 'Under Review',
        'prospect' => 'Application Sent',
        'negotiation' => 'University Accepted',
        'won' => 'Visa Processing',
        'lost' => 'Enrolled',
    ];
    
    foreach ($updates as $code => $newName) {
        $updated = DB::table('lead_pipeline_stages')
            ->where('code', $code)
            ->update(['name' => $newName]);
        
        if ($updated) {
            echo "✓ Updated '{$code}' to '{$newName}'\n";
        }
    }
    
    // Add new "Reject" stage
    $exists = DB::table('lead_pipeline_stages')
        ->where('code', 'reject')
        ->exists();
    
    if (! $exists) {
        $maxSort = DB::table('lead_pipeline_stages')
            ->where('lead_pipeline_id', 1)
            ->max('sort_order');
        
        DB::table('lead_pipeline_stages')->insert([
            'code' => 'reject',
            'name' => 'Reject',
            'probability' => 0,
            'sort_order' => $maxSort + 1,
            'lead_pipeline_id' => 1,
        ]);
        
        echo "✓ Added new stage 'Reject'\n";
    } else {
        echo "✓ Stage 'Reject' already exists\n";
    }
    
    echo "\n✓ Pipeline stages updated successfully!\n";
    
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}