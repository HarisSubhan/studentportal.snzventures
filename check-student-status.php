<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Checking Student Portal Users\n";
echo "==============================\n\n";

try {
    $users = DB::connection('student_portal')
        ->table('users')
        ->where('role', 'student')
        ->select('id', 'name', 'email', 'status')
        ->get();
    
    echo "Found " . $users->count() . " students:\n\n";
    
    foreach ($users as $user) {
        echo "ID: {$user->id}\n";
        echo "Name: {$user->name}\n";
        echo "Email: {$user->email}\n";
        echo "Status: {$user->status}\n";
        echo "---\n";
    }
    
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}