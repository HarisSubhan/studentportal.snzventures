<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking Documents for User ID 8\n";
echo "==================================\n\n";

try {
    // Check ALL documents to see if any belong to user 8
    $allDocs = \DB::connection('student_portal')->table('documents')->get();
    
    echo "Total documents in database: " . $allDocs->count() . "\n\n";
    
    echo "Documents grouped by user_id:\n";
    $grouped = $allDocs->groupBy('user_id');
    
    foreach ($grouped as $userId => $docs) {
        echo "User ID {$userId}: {$docs->count()} documents\n";
    }
    
    // Specifically check user 8
    echo "\n\nDocuments for User ID 8:\n";
    echo "-------------------------\n";
    
    $user8Docs = $allDocs->where('user_id', 8);
    
    if ($user8Docs->count() > 0) {
        foreach ($user8Docs as $doc) {
            echo "ID: {$doc->id}\n";
            echo "  Label: {$doc->label}\n";
            echo "  Category: {$doc->category}\n";
            echo "  Path: {$doc->path}\n";
            echo "  Created: {$doc->created_at}\n\n";
        }
    } else {
        echo "No documents found for user ID 8\n";
        echo "\nThis means the documents Jonas uploaded were NOT saved with user_id = 8\n";
        echo "They might have been saved with a different user_id or not saved at all\n";
    }
    
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}