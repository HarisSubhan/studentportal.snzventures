<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing Document Download..." . PHP_EOL;
echo "==========================" . PHP_EOL;

// Simulate the controller logic
$leadId = 1;
$docId = 2;

echo "Lead ID: $leadId" . PHP_EOL;
echo "Document ID: $docId" . PHP_EOL;
echo PHP_EOL;

// Fetch lead
$lead = \Webkul\Lead\Models\Lead::with('person')->find($leadId);
echo "Lead Found: " . ($lead ? 'YES' : 'NO') . PHP_EOL;
echo "Lead Title: " . ($lead->title ?? 'N/A') . PHP_EOL;

if ($lead && $lead->person) {
    echo "Person Found: YES" . PHP_EOL;
    echo "Person Name: " . $lead->person->name . PHP_EOL;
    
    // Get email
    $emails = is_array($lead->person->emails) ? $lead->person->emails : (is_string($lead->person->emails) ? json_decode($lead->person->emails, true) : []);
    $studentEmail = $emails[0]['value'] ?? null;
    echo "Student Email: " . ($studentEmail ?? 'N/A') . PHP_EOL;
    
    // Find student in portal
    $studentUser = \DB::connection('student_portal')
        ->table('users')
        ->where('email', $studentEmail)
        ->where('role', 'student')
        ->first();
    
    echo "Student User Found: " . ($studentUser ? 'YES (ID: ' . $studentUser->id . ')' : 'NO') . PHP_EOL;
    
    if ($studentUser) {
        // Fetch document
        $document = \DB::connection('student_portal')
            ->table('documents')
            ->where('id', $docId)
            ->first();
        
        echo "Document Found: " . ($document ? 'YES' : 'NO') . PHP_EOL;
        
        if ($document) {
            echo "Document Label: " . $document->label . PHP_EOL;
            echo "Document Path: " . $document->path . PHP_EOL;
            echo "Document Original Name: " . $document->original_name . PHP_EOL;
            echo "Document User ID: " . $document->user_id . PHP_EOL;
            echo "Student User ID: " . $studentUser->id . PHP_EOL;
            echo "Match: " . ($document->user_id === $studentUser->id ? 'YES' : 'NO') . PHP_EOL;
            
            // Check file exists
            $filePath = storage_path('app/public/' . $document->path);
            echo "File Path: " . $filePath . PHP_EOL;
            echo "File Exists: " . (file_exists($filePath) ? 'YES' : 'NO') . PHP_EOL;
        }
    }
}