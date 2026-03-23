<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Permission::truncate();
        $permissions = [
            # User Management Permissions
            [
                'name' => 'View Users',
                'guard_name' => 'web'
            ],
            [
                'name' => 'Create User',
                'guard_name' => 'web'
            ],
            [
                'name' => 'Edit User',
                'guard_name' => 'web'
            ],
            [
                'name' => 'Delete User',
                'guard_name' => 'web'
            ],
            [
                'name' => 'View Roles',
                'guard_name' => 'web'
            ],
            [
                'name' => 'Create Role',
                'guard_name' => 'web'
            ],
            [
                'name' => 'Edit Role',
                'guard_name' => 'web'
            ],
            [
                'name' => 'Delete Role',
                'guard_name' => 'web'
            ],
        ];

        foreach ($permissions as $key => $value) {
            Permission::create($value);
        }
    }
}
