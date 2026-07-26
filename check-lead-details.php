<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking Lead #7 Full Details\n";
echo "==============================\n\n";

try {
    $lead = DB::table('leads')->where('id', 7)->first();
    
    if ($lead) {
        echo "Lead ID: {$lead->id}\n";
        echo "Title: {$lead->title}\n";
        echo "Person ID: {$lead->person_id}\n";
        echo "User ID: {$lead->user_id}\n";
        echo "Pipeline Stage ID: {$lead->lead_pipeline_stage_id}\n\n";
        
        // Get person
        if ($lead->person_id) {
            $person = DB::table('persons')->where('id', $lead->person_id)->first();
            
            if ($person) {
                echo "Person Name: {$person->name}\n";
                echo "Person Emails (raw): {$person->emails}\n\n";
                
                $emails = json_decode($person->emails, true);
                echo "Person Emails (decoded):\n";
                print_r($emails);
                
                if (is_array($emails) && isset($emails[0]['value'])) {
                    $email = $emails[0]['value'];
                    echo "\nLooking for student with email: {$email}\n";
                    
                    $student = DB::connection('student_portal')
                        ->table('users')
                        ->where('email', $email)
                        ->where('role', 'student')
                        ->first();
                    
                    if ($student) {
                        echo "✓ Found student: {$student->name} (ID: {$student->id}, Status: {$student->status})\n";
                        
                        // Test the update
                        $updated = DB::connection('student_portal')
                            ->table('users')
                            ->where('id', $student->id)
                            ->update(['status' => 'under_review']);
                        
                        echo "✓ Test update result: " . ($updated ? 'Success' : 'Failed') . "\n";
                        
                        // Verify
                        $student2 = DB::connection('student_portal')
                            ->table('users')
                            ->where('id', $student->id)
                            ->first();
                        echo "✓ New status: {$student2->status}\n";
                        
                        // Reset back
                        DB::connection('student_portal')
                            ->table('users')
                            ->where('id', $student->id)
                            ->update(['status' => 'follow_up']);
                    } else {
                        echo "✗ No student found with this email\n";
                    }
                }
            } else {
                echo "✗ No person found\n";
            }
        } else {
            echo "✗ Lead has no person_id!\n";
        }
        
        // Get current stage
        $stage = DB::table('lead_pipeline_stages')->where('id', $lead->lead_pipeline_stage_id)->first();
        if ($stage) {
            echo "\nCurrent Stage: {$stage->name} (Code: {$stage->code})\n";
        }
        
    } else {
        echo "✗ Lead #7 not found\n";
    }
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}