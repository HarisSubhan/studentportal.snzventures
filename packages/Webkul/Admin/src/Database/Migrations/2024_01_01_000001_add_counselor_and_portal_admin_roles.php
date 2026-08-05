<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('roles')->insert([
            [
                'id' => 2,
                'name' => 'Counselor',
                'description' => 'Counselor role for managing student counseling',
                'permission_type' => 'custom',
                'permissions' => json_encode(['dashboard']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Portal Admin',
                'description' => 'Portal Admin role for managing student portal',
                'permission_type' => 'custom',
                'permissions' => json_encode(['dashboard']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('roles')->whereIn('id', [2, 3])->delete();
    }
};
