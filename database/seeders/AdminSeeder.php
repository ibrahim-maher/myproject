<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\AdminPermission;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure permissions exist first
        $this->call(AdminPermissionSeeder::class);

        // Create default admin users
        $admins = [
            [
                'name' => 'Super Administrator',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'),
                'role' => 'super_admin',
                'is_active' => true,
                'bio' => 'Super Administrator with full system access',
                'permissions' => [] // Super admin gets all permissions automatically
            ],
            [
                'name' => 'Content Manager',
                'email' => 'content@example.com',
                'password' => Hash::make('content123'),
                'role' => 'admin',
                'is_active' => true,
                'bio' => 'Content management administrator',
                'permissions' => [
                    'view_albums',
                    'create_albums',
                    'edit_albums',
                    'delete_albums',
                    'view_songs',
                    'create_songs',
                    'edit_songs',
                    'delete_songs',
                    'view_journalism',
                    'create_journalism',
                    'edit_journalism',
                    'delete_journalism',
                    'view_attachments',
                    'upload_attachments',
                    'edit_attachments',
                    'delete_attachments',
                    'view_analytics',
                    'export_data'
                ]
            ],
            [
                'name' => 'Guest Manager',
                'email' => 'guests@example.com',
                'password' => Hash::make('guests123'),
                'role' => 'admin',
                'is_active' => true,
                'bio' => 'Guest messages administrator',
                'permissions' => [
                    'view_guests',
                    'edit_guests',
                    'delete_guests',
                    'publish_guests',
                    'moderate_guests',
                    'view_analytics',
                    'export_data'
                ]
            ],
            [
                'name' => 'Editor',
                'email' => 'editor@example.com',
                'password' => Hash::make('editor123'),
                'role' => 'admin',
                'is_active' => true,
                'bio' => 'Content editor with limited permissions',
                'permissions' => [
                    'view_albums',
                    'edit_albums',
                    'view_songs',
                    'edit_songs',
                    'view_journalism',
                    'create_journalism',
                    'edit_journalism',
                    'view_attachments',
                    'upload_attachments',
                    'edit_attachments',
                    'view_guests',
                    'edit_guests',
                    'publish_guests'
                ]
            ],
            [
                'name' => 'Analytics Manager',
                'email' => 'analytics@example.com',
                'password' => Hash::make('analytics123'),
                'role' => 'admin',
                'is_active' => true,
                'bio' => 'Analytics and reporting specialist',
                'permissions' => [
                    'view_analytics',
                    'export_data',
                    'view_reports',
                    'view_guests',
                    'view_albums',
                    'view_songs',
                    'view_journalism',
                    'view_activity_logs'
                ]
            ],
            [
                'name' => 'System Administrator',
                'email' => 'system@example.com',
                'password' => Hash::make('system123'),
                'role' => 'admin',
                'is_active' => true,
                'bio' => 'System maintenance and backup administrator',
                'permissions' => [
                    'system_backup',
                    'system_settings',
                    'view_activity_logs',
                    'view_analytics',
                    'view_reports',
                    'export_data'
                ]
            ]
        ];

        foreach ($admins as $adminData) {
            $permissions = $adminData['permissions'] ?? [];
            unset($adminData['permissions']);

            $admin = Admin::firstOrCreate(
                ['email' => $adminData['email']],
                $adminData
            );

            // Assign permissions (Super admin gets all automatically via model logic)
            if ($admin->role !== 'super_admin' && !empty($permissions)) {
                $permissionIds = AdminPermission::whereIn('name', $permissions)->pluck('id');
                $admin->permissions()->sync($permissionIds);
            }
        }

        // Display created accounts information
        $this->command->info('Admin users created successfully!');
        $this->command->table(
            ['Name', 'Email', 'Password', 'Role', 'Status'],
            [
                ['Super Administrator', 'admin@example.com', 'admin123', 'Super Admin', 'Active'],
                ['Content Manager', 'content@example.com', 'content123', 'Admin', 'Active'],
                ['Guest Manager', 'guests@example.com', 'guests123', 'Admin', 'Active'],
                ['Editor', 'editor@example.com', 'editor123', 'Admin', 'Active'],
                ['Analytics Manager', 'analytics@example.com', 'analytics123', 'Admin', 'Active'],
                ['System Administrator', 'system@example.com', 'system123', 'Admin', 'Active'],
            ]
        );

        $this->command->warn('Please change these default passwords in production!');
    }
}
