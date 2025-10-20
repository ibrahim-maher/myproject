<?php

namespace Database\Seeders;

use App\Models\Song;
use App\Models\Album;
use Illuminate\Database\Seeder;

class SongSeeder extends Seeder
{
    public function run(): void
    {
        $albums = Album::all();

        foreach ($albums as $album) {
            $songCount = rand(3, 8);

            for ($i = 1; $i <= $songCount; $i++) {
                Song::create([
                    'album_id' => $album->id,
                    'title' => $this->generateSongTitle($album->type),
                    'lyrics' => $this->generateLyrics(),
                    'track_number' => $i,
                    'type' => $album->type,
                    'duration' => rand(180, 360), // 3-6 minutes
                ]);
            }
        }
    }

    private function generateSongTitle($type): string
    {
        $nationalTitles = [
            'يا وطني الحبيب',
            'أرض الكنانة',
            'بلادي بلادي',
            'نشيد الوطن',
            'عاش الوطن',
            'يا مصر أم الدنيا',
            'أغنية الوطن',
            'حبيبي يا وطن'
        ];

        $folkTitles = [
            'يا مسافر',
            'على دلعونا',
            'يا زريف الطول',
            'موال شعبي',
            'أغنية البادية',
            'يا حلو يا جميل',
            'دبكة شعبية',
            'تراث الأجداد'
        ];

        $emotionalTitles = [
            'حبيبي يا نور العين',
            'قلبي داب من الهوى',
            'يا حبيبي تعال',
            'عيونك حبيبي',
            'في عز الليل',
            'يا قلبي يا حبيبي',
            'أشتقلك'
        ];

        switch ($type) {
            case 1:
                return $nationalTitles[array_rand($nationalTitles)];
            case 2:
                return $folkTitles[array_rand($folkTitles)];
            case 3:
                return $emotionalTitles[array_rand($emotionalTitles)];
            default:
                return 'أغنية جميلة';
        }
    }

    private function generateLyrics(): string
    {
        $lyrics = [
            "يا حبيبي يا نور العين\nانت الغالي والثمين\nحبك في قلبي كمين\nوالشوق ليك حنين",
            "بلادي بلادي يا أرض السلام\nيا مهد الحضارة والكرام\nفيك العزة والإقدام\nوالمجد يا دار الأحلام",
            "على دلعونا وعلى دلعونا\nيا حلو يا مليح زينوا\nعالمية والقمر أضويا\nحبيبي يا نور عينيا",
        ];

        return $lyrics[array_rand($lyrics)];
    }
}
