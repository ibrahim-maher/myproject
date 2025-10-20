<?php

namespace Database\Seeders;

use App\Models\Journalism;
use Illuminate\Database\Seeder;

class JournalismSeeder extends Seeder
{
    public function run(): void
    {
        $journalismData = [
            [
                'newspaper' => 'global Tets',
                'description' => 'global test des',
                'file_path' => 'journalism/global_test.png',
                'file_type' => 'png',
                'published_at' => '2025-09-06',
                'is_local' => false,
            ],
            [
                'newspaper' => 'جريدة الشرق',
                'description' => 'د. ربيعة بن صباح الكواري : الذكرى السادسة لرجل الموسيقار عبدالعزيز ناصر',
                'file_path' => 'journalism/sharq_newspaper.png',
                'file_type' => 'png',
                'published_at' => '2025-09-06',
                'is_local' => true,
            ],
            [
                'newspaper' => 'جريدة الشرق',
                'description' => 'د. ربيعة بن صباح الكواري : الذكرى السادسة لرجل الموسيقار عبدالعزيز ناصر',
                'file_path' => 'journalism/sharq_33.png',
                'file_type' => 'png',
                'published_at' => '2025-09-07',
                'is_local' => true,
            ],
            [
                'newspaper' => 'جريدة الشرق 33',
                'description' => 'د. ربيعة بن صباح الكواري : الذكرى السادسة لرجل الموسيقار عبدالعزيز ناصر',
                'file_path' => 'journalism/sharq_special.png',
                'file_type' => 'png',
                'published_at' => '2025-09-07',
                'is_local' => true,
            ],
            [
                'newspaper' => 'جريدة الشرق الأوسط',
                'description' => 'د. ربيعة بن صباح الكواري : الذكرى السادسة لرجل الموسيقار عبدالعزيز ناصر',
                'file_path' => 'journalism/awsat.png',
                'file_type' => 'png',
                'published_at' => '2025-09-07',
                'is_local' => false,
            ],
            [
                'newspaper' => 'الراية القطرية',
                'description' => 'حوار خاص مع الموسيقار عبد العزيز ناصر حول مسيرته الفنية',
                'file_path' => 'journalism/raya.pdf',
                'file_type' => 'pdf',
                'published_at' => '2025-08-15',
                'is_local' => true,
            ],
            [
                'newspaper' => 'الخليج الإماراتية',
                'description' => 'الموسيقار عبد العزيز ناصر يحصل على جائزة الإبداع الموسيقي',
                'file_path' => 'journalism/khaleej.png',
                'file_type' => 'png',
                'published_at' => '2025-07-20',
                'is_local' => false,
            ],
            [
                'newspaper' => 'الوطن القطرية',
                'description' => 'معرض للتراث الموسيقي القطري بمشاركة الموسيقار عبد العزيز ناصر',
                'file_path' => 'journalism/watan.jpg',
                'file_type' => 'jpg',
                'published_at' => '2025-06-10',
                'is_local' => true,
            ],
        ];

        foreach ($journalismData as $data) {
            Journalism::create($data);
        }
    }
}
