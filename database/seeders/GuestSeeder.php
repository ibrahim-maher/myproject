<?php

namespace Database\Seeders;

use App\Models\Guest;
use Illuminate\Database\Seeder;

class GuestSeeder extends Seeder
{
    public function run(): void
    {
        $guests = [
            [
                'name' => 'أحمد محمد',
                'email' => 'ahmed@example.com',
                'comment' => 'أعمال رائعة ومبدعة، شكرا لك على هذا الفن الجميل',
                'datetime' => '2025-09-20 14:30:00',
                'country' => 'مصر',
                'view' => 1,
            ],
            [
                'name' => 'فاطمة علي',
                'email' => 'fatima@example.com',
                'comment' => 'الموسيقى تلامس القلب والروح، استمر في العطاء',
                'datetime' => '2025-09-19 16:45:00',
                'country' => 'السعودية',
                'view' => 0,
            ],
            [
                'name' => 'محمد الكواري',
                'email' => 'mohamed@example.com',
                'comment' => 'فخر للفن العربي والخليجي، بارك الله فيك',
                'datetime' => '2025-09-18 11:20:00',
                'country' => 'قطر',
                'view' => 1,
            ],
            [
                'name' => 'نورا أحمد',
                'email' => 'nora@example.com',
                'comment' => 'أغانيك تذكرني بالطفولة والذكريات الجميلة',
                'datetime' => '2025-09-17 19:15:00',
                'country' => 'الإمارات',
                'view' => 0,
            ],
            [
                'name' => 'عبدالله السالم',
                'email' => 'abdullah@example.com',
                'comment' => 'تراث أصيل وفن راقي، شكرا على هذا الإبداع',
                'datetime' => '2025-09-16 13:00:00',
                'country' => 'الكويت',
                'view' => 1,
            ],
            [
                'name' => 'مريم الزهراني',
                'email' => 'mariam@example.com',
                'comment' => 'أعمال خالدة ستبقى في ذاكرة الأجيال',
                'datetime' => '2025-09-15 10:30:00',
                'country' => 'البحرين',
                'view' => 0,
            ],
        ];

        foreach ($guests as $guest) {
            Guest::create($guest);
        }
    }
}
