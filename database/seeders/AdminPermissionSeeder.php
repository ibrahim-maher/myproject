<?php
// File: database/seeders/AdminPermissionSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdminPermission;

class AdminPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // User Management Permissions
            [
                'name' => 'view_users',
                'display_name' => 'View Users',
                'description' => 'View all system users',
                'group' => 'users'
            ],
            [
                'name' => 'create_users',
                'display_name' => 'Create Users',
                'description' => 'Create new system users',
                'group' => 'users'
            ],
            [
                'name' => 'edit_users',
                'display_name' => 'Edit Users',
                'description' => 'Edit existing system users',
                'group' => 'users'
            ],
            [
                'name' => 'delete_users',
                'display_name' => 'Delete Users',
                'description' => 'Delete system users',
                'group' => 'users'
            ],

            // Guest Management Permissions
            [
                'name' => 'view_guests',
                'display_name' => 'View Guest Messages',
                'description' => 'View all guest messages',
                'group' => 'guests'
            ],
            [
                'name' => 'create_guests',
                'display_name' => 'Create Guest Messages',
                'description' => 'Create new guest messages',
                'group' => 'guests'
            ],
            [
                'name' => 'edit_guests',
                'display_name' => 'Edit Guest Messages',
                'description' => 'Edit existing guest messages',
                'group' => 'guests'
            ],
            [
                'name' => 'delete_guests',
                'display_name' => 'Delete Guest Messages',
                'description' => 'Delete guest messages',
                'group' => 'guests'
            ],
            [
                'name' => 'publish_guests',
                'display_name' => 'Publish Guest Messages',
                'description' => 'Publish/unpublish guest messages',
                'group' => 'guests'
            ],
            [
                'name' => 'moderate_guests',
                'display_name' => 'Moderate Guest Messages',
                'description' => 'Moderate and manage guest message status',
                'group' => 'guests'
            ],

            // Album Management Permissions
            [
                'name' => 'view_albums',
                'display_name' => 'View Albums',
                'description' => 'View all albums',
                'group' => 'content'
            ],
            [
                'name' => 'create_albums',
                'display_name' => 'Create Albums',
                'description' => 'Create new albums',
                'group' => 'content'
            ],
            [
                'name' => 'edit_albums',
                'display_name' => 'Edit Albums',
                'description' => 'Edit existing albums',
                'group' => 'content'
            ],
            [
                'name' => 'delete_albums',
                'display_name' => 'Delete Albums',
                'description' => 'Delete albums',
                'group' => 'content'
            ],

            // Song Management Permissions
            [
                'name' => 'view_songs',
                'display_name' => 'View Songs',
                'description' => 'View all songs',
                'group' => 'content'
            ],
            [
                'name' => 'create_songs',
                'display_name' => 'Create Songs',
                'description' => 'Create new songs',
                'group' => 'content'
            ],
            [
                'name' => 'edit_songs',
                'display_name' => 'Edit Songs',
                'description' => 'Edit existing songs',
                'group' => 'content'
            ],
            [
                'name' => 'delete_songs',
                'display_name' => 'Delete Songs',
                'description' => 'Delete songs',
                'group' => 'content'
            ],

            // Journalism Management Permissions
            [
                'name' => 'view_journalism',
                'display_name' => 'View Journalism',
                'description' => 'View all journalism articles',
                'group' => 'journalism'
            ],
            [
                'name' => 'create_journalism',
                'display_name' => 'Create Journalism',
                'description' => 'Create new journalism articles',
                'group' => 'journalism'
            ],
            [
                'name' => 'edit_journalism',
                'display_name' => 'Edit Journalism',
                'description' => 'Edit existing journalism articles',
                'group' => 'journalism'
            ],
            [
                'name' => 'delete_journalism',
                'display_name' => 'Delete Journalism',
                'description' => 'Delete journalism articles',
                'group' => 'journalism'
            ],

            // Attachment Management Permissions
            [
                'name' => 'view_attachments',
                'display_name' => 'View Attachments',
                'description' => 'View all attachments',
                'group' => 'attachments'
            ],
            [
                'name' => 'upload_attachments',
                'display_name' => 'Upload Attachments',
                'description' => 'Upload new attachments',
                'group' => 'attachments'
            ],
            [
                'name' => 'edit_attachments',
                'display_name' => 'Edit Attachments',
                'description' => 'Edit existing attachments',
                'group' => 'attachments'
            ],
            [
                'name' => 'delete_attachments',
                'display_name' => 'Delete Attachments',
                'description' => 'Delete attachments',
                'group' => 'attachments'
            ],

            // Analytics & Reports Permissions
            [
                'name' => 'view_analytics',
                'display_name' => 'View Analytics',
                'description' => 'Access dashboard analytics and statistics',
                'group' => 'analytics'
            ],
            [
                'name' => 'export_data',
                'display_name' => 'Export Data',
                'description' => 'Export system data to various formats',
                'group' => 'analytics'
            ],
            [
                'name' => 'view_reports',
                'display_name' => 'View Reports',
                'description' => 'Access detailed system reports',
                'group' => 'analytics'
            ],

            // System Management Permissions
            [
                'name' => 'system_backup',
                'display_name' => 'System Backup',
                'description' => 'Create and manage system backups',
                'group' => 'system'
            ],
            [
                'name' => 'system_settings',
                'display_name' => 'System Settings',
                'description' => 'Access and modify system settings',
                'group' => 'system'
            ],
            [
                'name' => 'view_activity_logs',
                'display_name' => 'View Activity Logs',
                'description' => 'View system activity and audit logs',
                'group' => 'system'
            ],
            [
                'name' => 'manage_admins',
                'display_name' => 'Manage Admins',
                'description' => 'Create, edit, and delete admin users',
                'group' => 'system'
            ],
            [
                'name' => 'manage_permissions',
                'display_name' => 'Manage Permissions',
                'description' => 'Assign and revoke permissions',
                'group' => 'system'
            ],
            [
                'name' => 'super_admin',
                'display_name' => 'Super Admin Access',
                'description' => 'Full unrestricted access to all system features',
                'group' => 'system'
            ]
        ];

        foreach ($permissions as $permission) {
            AdminPermission::firstOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }

        $this->command->info('Admin permissions created successfully!');
    }
}
