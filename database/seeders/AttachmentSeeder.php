<?php

namespace Database\Seeders;

use App\Models\Attachment;
use Illuminate\Database\Seeder;

class AttachmentSeeder extends Seeder
{
    public function run(): void
    {
        $attachments = [
            [
                'type' => 'image',
                'title' => 'صورة من حفل موسيقي',
                'description' => 'صورة من أحد الحفلات الموسيقية للفنان عبد العزيز ناصر',
                'file_path' => 'attachments/concert1.jpg',
                'file_type' => 'jpg',
                'file_size' => 2048576,
            ],
            [
                'type' => 'image',
                'title' => 'مع الفرقة الموسيقية',
                'description' => 'صورة جماعية مع أعضاء الفرقة الموسيقية',
                'file_path' => 'attachments/band.jpg',
                'file_type' => 'jpg',
                'file_size' => 1536000,
            ],
            [
                'type' => 'video',
                'title' => 'مقطع من الحفل الموسيقي',
                'description' => 'مقطع فيديو من الحفل الموسيقي السنوي',
                'file_path' => 'attachments/concert_video.mp4',
                'file_type' => 'mp4',
                'file_size' => 52428800,
            ],
            [
                'type' => 'image',
                'title' => 'جلسة تسجيل',
                'description' => 'صور من جلسة تسجيل في الاستوديو',
                'file_path' => 'attachments/studio.jpg',
                'file_type' => 'jpg',
                'file_size' => 1024000,
            ],
            [
                'type' => 'video',
                'title' => 'لقاء تلفزيوني',
                'description' => 'مقطع من لقاء تلفزيوني مع الموسيقار',
                'file_path' => 'attachments/interview.mp4',
                'file_type' => 'mp4',
                'file_size' => 78643200,
            ],
            [
                'type' => 'image',
                'title' => 'تكريم رسمي',
                'description' => 'صورة من حفل التكريم الرسمي',
                'file_path' => 'attachments/award.jpg',
                'file_type' => 'jpg',
                'file_size' => 2560000,
            ],
        ];

        foreach ($attachments as $attachment) {
            Attachment::create($attachment);
        }
    }
}
