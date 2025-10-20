<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Monitor;
use App\Models\Role;

class MonitorSeeder extends Seeder
{
    public function run(): void
    {
        // Create monitor users
        $monitors = [
            [
                'name' => 'Guest Monitor',
                'email' => 'monitor@example.com',
                'password' => Hash::make('monitor123'),
                'is_active' => true,
            ],
            [
                'name' => 'John Monitor',
                'email' => 'john.monitor@example.com',
                'password' => Hash::make('john123'),
                'is_active' => true,
            ],
            [
                'name' => 'Sarah Supervisor',
                'email' => 'sarah.supervisor@example.com',
                'password' => Hash::make('sarah123'),
                'is_active' => true,
            ],
        ];

        foreach ($monitors as $monitorData) {
            $monitor = Monitor::updateOrCreate(
                ['email' => $monitorData['email']],
                $monitorData
            );

            // Assign roles
            if ($monitorData['email'] === 'monitor@example.com') {
                $role = Role::where('name', 'monitor')->first();
                if ($role) {
                    $monitor->assignRole($role);
                }
            } elseif ($monitorData['email'] === 'john.monitor@example.com') {
                $role = Role::where('name', 'monitor')->first();
                if ($role) {
                    $monitor->assignRole($role);
                }
            } elseif ($monitorData['email'] === 'sarah.supervisor@example.com') {
                $role = Role::where('name', 'supervisor')->first();
                if ($role) {
                    $monitor->assignRole($role);
                }
            }
        }
    }
}
