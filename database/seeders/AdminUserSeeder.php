<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin
        AdminUser::create([
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        // Create Regular Admin
        AdminUser::create([
            'name' => 'مدير النظام',
            'email' => 'manager@abdulaziz.com',
            'password' => Hash::make('manager123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}
