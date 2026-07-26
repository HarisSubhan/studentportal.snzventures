<?php

namespace Webkul\Installer\Database\Seeders\User;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @param  array  $parameters
     * @return void
     */
    public function run($parameters = [])
    {
        DB::table('users')->delete();

        DB::table('roles')->delete();

        $defaultLocale = $parameters['locale'] ?? config('app.locale');

        DB::table('roles')->insert([
            [
                'id' => 1,
                'name' => trans('installer::app.seeders.user.role.administrator', [], $defaultLocale),
                'description' => trans('installer::app.seeders.user.role.administrator-role', [], $defaultLocale),
                'permission_type' => 'all',
                'status' => 1,
            ],
            [
                'id' => 2,
                'name' => 'Counselor',
                'description' => 'Counselor role for managing student counseling',
                'permission_type' => 'custom',
                'status' => 1,
            ],
            [
                'id' => 3,
                'name' => 'Portal Admin',
                'description' => 'Portal Admin role for managing student portal',
                'permission_type' => 'custom',
                'status' => 1,
            ],
        ]);
    }
}
