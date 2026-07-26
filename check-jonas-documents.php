<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking Documents for Jonas Santiago (Lead #5)\n";
echo "================================================\n\n";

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
    
    // Check for documents using the SAME query as LeadController
    $studentDocuments = \DB::connection('student_portal')
        ->table('documents')
        ->where('user_id', $studentUser->id)
        ->get()
        ->groupBy('category');
    
    echo "Documents found by category:\n";
    echo "Total categories: " . $studentDocuments->count() . "\n\n";
    
    foreach ($studentDocuments as $category => $docs) {
        echo "Category: {$category} ({$docs->count()} documents)\n";
        foreach ($docs as $doc) {
            echo "  - {$doc->label}\n";
        }
    }
    
    if ($studentDocuments->count() == 0) {
        echo "\n✗ No documents found - this is why admin view shows 'No documents uploaded yet'\n";
    }
    
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}