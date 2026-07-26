<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Creating Student Portal User for Existing Lead\n";
echo "==============================================\n\n";

try {
    // Get lead #4
    $lead = \Webkul\Lead\Models\Lead::find(4);
    
    if (! $lead || ! $lead->person) {
        echo "✗ Lead #4 or person not found\n";
        exit;
    }
    
    echo "Lead: {$lead->title}\n";
    echo "Person ID: {$lead->person->id}\n";
    
    // Get email from person
    $emails = is_array($lead->person->emails) ? $lead->person->emails : (is_string($lead->person->emails) ? json_decode($lead->person->emails, true) : []);
    $email = $emails[0]['value'] ?? null;
    
    if (! $email) {
        echo "✗ No email found for person\n";
        exit;
    }
    
    echo "Email: {$email}\n\n";
    
    // Check if user already exists in student portal
    $existingUser = \DB::connection('student_portal')
        ->table('users')
        ->where('email', $email)
        ->first();
    
    if ($existingUser) {
        echo "✓ User already exists in student portal (ID: {$existingUser->id})\n";
    } else {
        // Create user in student portal
        try {
            \DB::connection('student_portal')->table('users')->insert([
                'name' => $lead->person->name,
                'email' => $email,
                'password' => bcrypt('password'), // Default password
                'role' => 'student',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            echo "✓ Created user in student portal database\n";
        } catch (\Exception $e) {
            echo "✗ ERROR creating user: {$e->getMessage()}\n";
            exit;
        }
    }
    
    echo "\n✓ Done! Now refresh the lead view page to see Student Portal Data section.\n";
    
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}