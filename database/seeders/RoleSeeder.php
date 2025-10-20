<?php
// Seeder: RoleSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'monitor',
                'display_name' => 'Monitor',
                'description' => 'Can view and export guest messages (read-only access)',
                'permissions' => [
                    'view_guests',
                    'export_guests',
                    'view_guest_statistics'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'supervisor',
                'display_name' => 'Supervisor',
                'description' => 'Can monitor activities and view detailed reports',
                'permissions' => [
                    'view_guests',
                    'export_guests',
                    'view_guest_statistics',
                    'view_detailed_reports'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'readonly_admin',
                'display_name' => 'Read-Only Admin',
                'description' => 'Admin with read-only permissions',
                'permissions' => [
                    'view_guests',
                    'export_guests',
                    'view_guest_statistics',
                    'view_detailed_reports',
                    'view_admin_sections'
                ],
                'is_active' => true,
            ],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }
    }
}
