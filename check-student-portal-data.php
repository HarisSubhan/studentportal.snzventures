<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking Student Portal Data\n";
echo "============================\n\n";

try {
    // Check all users in student portal
    $users = DB::connection('student_portal')
        ->table('users')
        ->get();
    
    echo "Total users in student portal: " . $users->count() . "\n\n";
    
    if ($users->count() > 0) {
        echo "Users:\n";
        foreach ($users as $user) {
            echo "  - ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: {$user->role}\n";
        }
    } else {
        echo "No users found in student portal database\n";
    }
    
    // Check if the email exists in main CRM
    echo "\n\nChecking main CRM database for this email:\n";
    $mainDbUser = DB::table('portal_users')
        ->where('email', 'pywip@mailinator.com')
        ->first();
    
    if ($mainDbUser) {
        echo "✓ Found in main CRM portal_users table:\n";
        echo "  ID: {$mainDbUser->id}\n";
        echo "  Name: {$mainDbUser->name}\n";
        echo "  Email: {$mainDbUser->email}\n";
        echo "  Role: {$mainDbUser->role}\n";
    } else {
        echo "✗ NOT found in main CRM portal_users table\n";
    }
    
} catch (\Exception $e) {
    echo "✗ ERROR: " . $e->getMessage() . "\n";
}