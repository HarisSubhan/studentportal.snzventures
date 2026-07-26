<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking All Documents in Student Portal\n";
echo "=========================================\n\n";

try {
    // Check all documents
    $documents = \DB::connection('student_portal')
        ->table('documents')
        ->get();
    
    echo "Total documents in portal: " . $documents->count() . "\n\n";
    
    if ($documents->count() > 0) {
        foreach ($documents as $doc) {
            echo "Document ID: {$doc->id}\n";
            echo "  User ID: {$doc->user_id}\n";
            echo "  Label: {$doc->label}\n";
            echo "  Category: {$doc->category}\n";
            echo "  Slug: {$doc->slug}\n";
            echo "  Path: {$doc->path}\n";
            echo "  Original Name: {$doc->original_name}\n";
            echo "  Created: {$doc->created_at}\n\n";
        }
    } else {
        echo "No documents found in the entire student portal database\n";
    }
    
    // Check all users
    echo "\n\nAll Users in Student Portal:\n";
    echo "============================\n";
    $users = \DB::connection('student_portal')->table('users')->get();
    
    foreach ($users as $user) {
        echo "ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: {$user->role}\n";
    }
    
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}