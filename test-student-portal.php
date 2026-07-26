<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing Student Portal Database Connection\n";
echo "==========================================\n\n";

try {
    $student = DB::connection('student_portal')
        ->table('users')
        ->where('email', 'pywip@mailinator.com')
        ->where('role', 'student')
        ->first();
    
    if ($student) {
        echo "✓ Student found in users table\n";
        echo "  ID: {$student->id}\n";
        echo "  Name: {$student->name}\n";
        echo "  Email: {$student->email}\n";
        echo "  Role: {$student->role}\n\n";
        
        // Check for applications
        $application = DB::connection('student_portal')
            ->table('applications')
            ->where('user_id', $student->id)
            ->first();
        
        if ($application) {
            echo "✓ Application found\n";
        } else {
            echo "✗ No application found\n";
        }
        
        // Check for documents
        $documents = DB::connection('student_portal')
            ->table('documents')
            ->where('user_id', $student->id)
            ->get();
        
        echo "\n✓ Documents found: " . $documents->count() . "\n";
        foreach ($documents as $doc) {
            echo "  - {$doc->label} ({$doc->category})\n";
        }
    } else {
        echo "✗ Student NOT found in users table\n";
    }
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}