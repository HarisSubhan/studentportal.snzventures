<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Webkul\StudentPortal\Models\PortalUser;
use Webkul\Lead\Models\Lead;
use Webkul\Contact\Repositories\PersonRepository;

$personRepository = app(PersonRepository::class);

// Find all leads without a person_id
$leadsWithoutPerson = Lead::whereNull('person_id')->get();

echo "Found " . $leadsWithoutPerson->count() . " leads without a contact person\n\n";

foreach ($leadsWithoutPerson as $lead) {
    echo "Processing lead #{$lead->id}: {$lead->title}\n";
    
    // Try to find matching student by title (format: "Name - New Student Lead")
    if (str_contains($lead->title, ' - New Student Lead')) {
        $studentName = str_replace(' - New Student Lead', '', $lead->title);
        
        // Find student portal user by name
        $student = PortalUser::where('name', $studentName)->where('role', 'student')->first();
        
        if ($student) {
            echo "  - Found student: {$student->name} ({$student->email})\n";
            
            // Check if student exists in student portal database
            $portalUser = \DB::connection('student_portal')
                ->table('users')
                ->where('email', $student->email)
                ->first();
            
            if (! $portalUser) {
                // Create user in student portal database
                try {
                    \DB::connection('student_portal')->table('users')->insert([
                        'name' => $student->name,
                        'email' => $student->email,
                        'password' => $student->password,
                        'role' => 'student',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    echo "  - Created student portal user\n";
                } catch (\Exception $e) {
                    echo "  - ERROR creating student portal user: {$e->getMessage()}\n";
                }
            } else {
                echo "  - Student portal user already exists\n";
            }
            
            // Check if person already exists
            $existingPerson = \Webkul\Contact\Models\Person::whereJsonContains('emails', [['value' => $student->email]])->first();
            
            if ($existingPerson) {
                echo "  - Person already exists (ID: {$existingPerson->id})\n";
                $person = $existingPerson;
            } else {
                // Create person record
                try {
                    $person = $personRepository->create([
                        'entity_type' => 'persons',
                        'name' => $student->name,
                        'emails' => [
                            ['value' => $student->email, 'label' => 'Email']
                        ],
                        'contact_numbers' => $student->phone ? [
                            ['value' => $student->phone, 'label' => 'Phone']
                        ] : [],
                    ]);
                    echo "  - Created person (ID: {$person->id})\n";
                } catch (\Exception $e) {
                    echo "  - ERROR creating person: {$e->getMessage()}\n";
                    continue;
                }
            }
            
            // Link person to lead
            $lead->update(['person_id' => $person->id]);
            echo "  - Linked person to lead ✓\n\n";
        } else {
            echo "  - No matching student found in portal\n\n";
        }
    } else {
        echo "  - Skipping (not a student lead)\n\n";
    }
}

echo "Backfill complete!\n";