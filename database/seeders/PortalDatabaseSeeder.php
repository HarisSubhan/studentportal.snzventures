<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Webkul\StudentPortal\Models\Application;
use Webkul\StudentPortal\Models\Notification;
use Webkul\StudentPortal\Models\PortalUser;

class PortalDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = PortalUser::create([
            'name' => 'Admin',
            'email' => 'admin@portal.test',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $counselor = PortalUser::create([
            'name' => 'Sara Counselor',
            'email' => 'counselor@portal.test',
            'password' => 'password',
            'role' => 'counselor',
        ]);

        $student = PortalUser::create([
            'name' => 'Ali Student',
            'email' => 'student@portal.test',
            'phone' => '+92 300 0000000',
            'password' => 'password',
            'role' => 'student',
            'counselor_id' => $counselor->id,
            'status' => 'follow_up',
            'consent_accepted_at' => now(),
        ]);

        Application::create([
            'user_id' => $student->id,
            'current_stage' => 2,
            'data' => [
                'given_name' => 'Ali',
                'family_name' => 'Khan',
                'preferred_country' => 'Lithuania',
                'cgpa' => '3.6',
            ],
        ]);

        Notification::create([
            'user_id' => $student->id,
            'title' => 'Welcome to SnZ Ventures Portal',
            'body' => 'Complete your admission form in 3 stages and upload required documents.',
        ]);
    }
}
