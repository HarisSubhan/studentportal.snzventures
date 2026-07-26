<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking Documents for Lead #5\n";
echo "================================\n\n";

try {
    // Get lead #5
    $lead = \Webkul\Lead\Models\Lead::find(5);
    
    if (! $lead || ! $lead->person) {
        echo "✗ Lead #5 or person not found\n";
        exit;
    }
    
    echo "Lead: {$lead->title}\n";
    echo "Person: {$lead->person->name}\n\n";
    
    // Get email from person
    $emails = is_array($lead->person->emails) ? $lead->person->emails : (is_string($lead->person->emails) ? json_decode($lead->person->emails, true) : []);
    $email = $emails[0]['value'] ?? null;
    
    echo "Email: {$email}\n\n";
    
    // Check if user exists in student portal
    $studentUser = \DB::connection('student_portal')
        ->table('users')
        ->where('email', $email)
        ->first();
    
    if (! $studentUser) {
        echo "✗ Student not found in student portal\n";
        exit;
    }
    
    echo "✓ Student found in portal (ID: {$studentUser->id})\n\n";
    
    // Check for documents
    $documents = \DB::connection('student_portal')
        ->table('documents')
        ->where('user_id', $studentUser->id)
        ->get();
    
    echo "Documents found: " . $documents->count() . "\n";
    
    if ($documents->count() > 0) {
        foreach ($documents as $doc) {
            echo "  - {$doc->label} ({$doc->category})\n";
            echo "    Path: {$doc->path}\n";
            echo "    Created: {$doc->created_at}\n\n";
        }
    } else {
        echo "✗ No documents found for this student\n";
    }
    
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}