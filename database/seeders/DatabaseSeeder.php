<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            AlbumSeeder::class,
            SongSeeder::class,
            JournalismSeeder::class,
            AttachmentSeeder::class,
            GuestSeeder::class,
            RoleSeeder::class,
            MonitorSeeder::class,
            AdminPermissionSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
