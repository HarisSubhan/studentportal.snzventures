<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Webkul\Contact\Repositories\PersonRepository;
use Webkul\Lead\Repositories\LeadRepository;
use Webkul\Lead\Repositories\PipelineRepository;
use Webkul\Lead\Repositories\StageRepository;
use Webkul\User\Repositories\UserRepository;

// Get repositories
$personRepository = app(PersonRepository::class);
$leadRepository = app(LeadRepository::class);
$pipelineRepository = app(PipelineRepository::class);
$stageRepository = app(StageRepository::class);
$userRepository = app(UserRepository::class);

// Get default pipeline and first stage
$pipeline = $pipelineRepository->getDefaultPipeline();
$stage = $pipeline->stages()->first();

// Get a default user (admin)
$user = $userRepository->first();

echo "Default Pipeline: " . $pipeline->name . "\n";
echo "Default Stage: " . $stage->name . "\n";
echo "Default User: " . ($user ? $user->name : 'None') . "\n\n";

// Fetch students from student portal
$students = \DB::connection('student_portal')
    ->table('users')
    ->where('role', 'student')
    ->get();

echo "Found " . $students->count() . " students\n\n";

foreach ($students as $student) {
    echo "Processing: " . $student->name . " (" . $student->email . ")\n";
    
    // Check if person already exists by searching for email in JSON
    $existingPerson = null;
    $allPersons = $personRepository->all();
    
    foreach ($allPersons as $person) {
        $emails = is_string($person->emails) ? json_decode($person->emails, true) ?? [] : $person->emails;
        foreach ($emails as $email) {
            if (is_array($email) && $email['value'] === $student->email) {
                $existingPerson = $person;
                break 2;
            }
        }
    }
    
    if ($existingPerson) {
        echo "  - Person already exists (ID: " . $existingPerson->id . ")\n";
        $person = $existingPerson;
    } else {
        // Create person using DB directly to avoid attribute issues
        $personData = [
            'name' => $student->name,
            'emails' => json_encode([
                [
                    'value' => $student->email,
                    'label' => 'work'
                ]
            ]),
            'contact_numbers' => $student->phone ? json_encode([
                [
                    'value' => $student->phone,
                    'label' => 'work'
                ]
            ]) : json_encode([]),
            'created_at' => now(),
            'updated_at' => now(),
        ];
        
        $personId = \DB::table('persons')->insertGetId($personData);
        $person = $personRepository->find($personId);
        echo "  - Created person (ID: " . $person->id . ")\n";
    }
    
    // Check if lead already exists
    $existingLead = $leadRepository->findOneByField('person_id', $person->id);
    
    if ($existingLead) {
        echo "  - Lead already exists (ID: " . $existingLead->id . ")\n";
    } else {
        // Create lead using DB directly to avoid attribute issues
        $leadData = [
            'title' => 'Student: ' . $student->name,
            'person_id' => $person->id,
            'lead_pipeline_id' => $pipeline->id,
            'lead_pipeline_stage_id' => $stage->id,
            'lead_value' => 0,
            'user_id' => $user ? $user->id : null,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        
        $leadId = \DB::table('leads')->insertGetId($leadData);
        $lead = $leadRepository->find($leadId);
        echo "  - Created lead (ID: " . $lead->id . ")\n";
    }
    
    echo "\n";
}

echo "Import completed!\n";