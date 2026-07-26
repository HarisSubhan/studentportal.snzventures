<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing Document Fetch for Ali Student..." . PHP_EOL;
echo "========================================" . PHP_EOL;

// Get Ali's email from CRM
$lead = \Webkul\Lead\Models\Lead::with('person')->find(1);
$person = $lead->person;

echo "Lead: " . $lead->title . PHP_EOL;
echo "Person: " . $person->name . PHP_EOL;
echo "Emails: " . PHP_EOL;
print_r($person->emails);

$emails = is_array($person->emails) ? $person->emails : (is_string($person->emails) ? json_decode($person->emails, true) : []);
$studentEmail = $emails[0]['value'] ?? null;

echo PHP_EOL . "Student Email: " . $studentEmail . PHP_EOL;

// Try to find in student portal
$studentUser = \DB::connection('student_portal')
    ->table('users')
    ->where('email', $studentEmail)
    ->where('role', 'student')
    ->first();

echo "Student Found: " . ($studentUser ? 'YES (ID: ' . $studentUser->id . ')' : 'NO') . PHP_EOL;

if ($studentUser) {
    $docs = \DB::connection('student_portal')
        ->table('documents')
        ->where('user_id', $studentUser->id)
        ->get()
        ->groupBy('category');
    
    echo "Documents Count: " . $docs->flatten()->count() . PHP_EOL;
    echo "Categories: " . implode(', ', $docs->keys()->toArray()) . PHP_EOL;
    
    echo PHP_EOL . "Documents Details:" . PHP_EOL;
    foreach ($docs as $category => $documents) {
        echo "Category: " . $category . PHP_EOL;
        foreach ($documents as $doc) {
            echo "  - " . $doc->label . " (" . $doc->original_name . ")" . PHP_EOL;
        }
    }
}