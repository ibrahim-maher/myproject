@extends('layouts.frontend')

@section('title', $album->name . ' - الموسيقار عبد العزيز ناصر')

@section('header-content')
<div class="customCssMainWrapper">
    <!-- Central circular hero element -->
    <div class="customCssHeroCircle">
        <div class="customCssCircleContent"></div>
        <img src="{{ asset('assets/images/artist.png') }}" alt="الموسيقار عبد العزيز ناصر">
    </div>

    <a href="{{ route('art-works.national') }}" class="customCssNavButton customCssBtnTop">الاعمال الوطنية</a>
    <a href="{{ route('art-works.heritage') }}" class="customCssNavButton customCssBtnRight">الاعمال التراثية</a>
    <a href="{{ route('art-works.emotional') }}" class="customCssNavButton customCssBtnBottomRight">الاعمال العاطفية</a>
    <a href="{{ route('art-works.kids') }}" class="customCssNavButton customCssBtnBottomLeft">اغاني اطفال</a>
    <a href="{{ route('art-works.patriotic') }}" class="customCssNavButton customCssBtnLeft">الاعمال القومية</a>
</div>
@endsection

@section('content')
<div class="content-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <!-- Songs Table -->
                <div style="background: #ebdac0; border-radius: 10px; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.1); border: 2px solid #ddd; margin: 30px auto;">

                    <!-- Album Header -->
                    <div style="background: #750101; padding: 20px; text-align: center;">
                        <h4 style="color: white; margin: 0; font-size: 1.5rem; font-weight: bold; text-shadow: 1px 1px 3px rgba(0,0,0,0.3);">
                            {{ $album->name }}
                        </h4>
                    </div>

                    @if($album->songs->count() > 0)
                    <!-- Table -->
                    <table style="width: 100%; border-collapse: collapse;">
                        <!-- Header -->
                        <thead>
                            <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd;">
                                <th style="padding: 15px 20px; text-align: right; font-weight: bold; color: #333; border-right: 1px solid #ddd;">
                                    اسم الاغنية
                                </th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: bold; color: #333; border-right: 1px solid #ddd;">
                                    استماع
                                </th>
                                <th style="padding: 15px 20px; text-align: center; font-weight: bold; color: #333;">
                                    تحميل
                                </th>
                            </tr>
                        </thead>

                        <!-- Body -->
                        <tbody>
                            @foreach($album->songs->sortBy('track_number') as $index => $song)
                            <tr style="border-bottom: 1px solid #eee; transition: background-color 0.3s;"
                                onmouseover="this.style.backgroundColor='rgba(255,140,0,0.05)'"
                                onmouseout="this.style.backgroundColor='white'">

                                <!-- Song Name -->
                                <td style="padding: 15px 20px; text-align: right; color: #750101; font-weight: 500; border-right: 1px solid #750101; cursor: pointer;"
                                    onclick="@if($song->audio_file) window.open('{{ $song->audio_file_url }}', '_blank') @endif"
                                    title="@if($song->audio_file) اضغط للاستماع @endif">
                                    {{ $song->title }}
                                </td>

                                <!-- Listen Button -->
                                <td style="padding: 15px 20px; text-align: center; border-right: 1px solid #eee;">
                                    @if($song->audio_file)
                                    <a href="{{ $song->audio_file_url }}"
                                        target="_blank"
                                        style="background: #750101; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: 500; display: inline-block; min-width: 70px; transition: all 0.3s;"
                                        onmouseover="this.style.backgroundColor='#0056b3'; this.style.transform='translateY(-1px)'"
                                        onmouseout="this.style.backgroundColor='#750101'; this.style.transform='translateY(0)'">
                                        استماع
                                    </a>
                                    @else
                                    <span style="color: #999; font-size: 1.2rem;">-</span>
                                    @endif
                                </td>

                                <!-- Download Button -->
                                <td style="padding: 15px 20px; text-align: center;">
                                    @if($song->audio_file)
                                    <a href="{{ $song->audio_file_url }}"
                                        download
                                        style="background: #750101; color: white; padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: 500; display: inline-block; min-width: 70px; transition: all 0.3s;"
                                        onmouseover="this.style.backgroundColor='#1e7e34'; this.style.transform='translateY(-1px)'"
                                        onmouseout="this.style.backgroundColor='#750101'; this.style.transform='translateY(0)'">
                                        تحميل
                                    </a>
                                    @else
                                    <span style="color: #999; font-size: 1.2rem;">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <!-- Empty State -->
                    <div style="padding: 60px 20px; text-align: center; background: white;">
                        <div style="font-size: 4rem; color: #ddd; margin-bottom: 20px;">♪</div>
                        <h5 style="color: #666; margin-bottom: 10px;">لا توجد أغاني في هذا الألبوم حالياً</h5>
                        <p style="color: #999; margin: 0;">سيتم إضافة الأغاني قريباً</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Responsive Styles -->
<style>
    @media (max-width: 768px) {
        .content-section table {
            font-size: 14px;
        }

        .content-section th,
        .content-section td {
            padding: 10px 12px !important;
        }

        .content-section a {
            padding: 6px 12px !important;
            font-size: 0.8rem !important;
            min-width: 60px !important;
        }
    }

    @media (max-width: 480px) {

        .content-section table,
        .content-section thead,
        .content-section tbody,
        .content-section th,
        .content-section td,
        .content-section tr {
            display: block;
        }

        .content-section thead tr {
            position: absolute;
            top: -9999px;
            left: -9999px;
        }

        .content-section tr {
            border: 1px solid #ccc;
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 5px;
            background: white;
        }

        .content-section td {
            border: none !important;
            position: relative;
            padding: 8px 8px 8px 50% !important;
            text-align: right !important;
        }

        .content-section td:before {
            content: attr(data-label);
            position: absolute;
            left: 6px;
            width: 45%;
            padding-right: 10px;
            white-space: nowrap;
            font-weight: bold;
            color: #333;
        }

        .content-section td:nth-of-type(1):before {
            content: "اسم الأغنية: ";
        }

        .content-section td:nth-of-type(2):before {
            content: "استماع: ";
        }

        .content-section td:nth-of-type(3):before {
            content: "تحميل: ";
        }
    }
</style>
@endsection