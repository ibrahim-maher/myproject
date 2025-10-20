<?php

namespace Database\Seeders;

use App\Models\Album;
use Illuminate\Database\Seeder;

class AlbumSeeder extends Seeder
{
    public function run(): void
    {
        $albums = [
            [
                'name' => 'أشواق عربي فخر',
                'description' => 'مجموعة من الأعمال الوطنية التي تعبر عن الفخر العربي والهوية الوطنية',
                'type' => 1, // national
                'release_year' => 2020,
                'is_active' => true,
            ],
            [
                'name' => 'عيش بخير',
                'description' => 'أعمال فولكلورية تراثية تحتفي بالثقافة الشعبية',
                'type' => 2, // folk
                'release_year' => 2019,
                'is_active' => true,
            ],
            [
                'name' => 'وطن الاحساس بوطني',
                'description' => 'مجموعة من الأغاني العاطفية الوطنية',
                'type' => 1, // national
                'release_year' => 2021,
                'is_active' => true,
            ],
            [
                'name' => 'الهدف واحد',
                'description' => 'أعمال تراثية شعبية من التراث الخليجي',
                'type' => 2, // folk
                'release_year' => 2018,
                'is_active' => true,
            ],
            [
                'name' => 'أحبك موت',
                'description' => 'مجموعة من الأغاني العاطفية الرومانسية',
                'type' => 3, // emotional
                'release_year' => 2017,
                'is_active' => true,
            ],
            [
                'name' => 'سنينة الاجيان عام 2013',
                'description' => 'أعمال وطنية تاريخية تحتفي بالذكريات',
                'type' => 1, // national
                'release_year' => 2013,
                'is_active' => true,
            ],
            [
                'name' => 'لاحبك فلسطين',
                'description' => 'أعمال وطنية مخصصة لفلسطين والقضية العربية',
                'type' => 1, // national
                'release_year' => 2022,
                'is_active' => true,
            ],
            [
                'name' => 'نفس بخيتني',
                'description' => 'أعمال عاطفية تعبر عن المشاعر الإنسانية',
                'type' => 3, // emotional
                'release_year' => 2016,
                'is_active' => true,
            ],
            [
                'name' => 'فستان عام 2010',
                'description' => 'مجموعة متنوعة من الأعمال الفولكلورية',
                'type' => 2, // folk
                'release_year' => 2010,
                'is_active' => true,
            ],
            [
                'name' => 'اضرب للروق همي',
                'description' => 'أعمال تراثية من الفولكلور الشعبي',
                'type' => 2, // folk
                'release_year' => 2015,
                'is_active' => true,
            ],
        ];

        foreach ($albums as $albumData) {
            Album::create($albumData);
        }
    }
}
