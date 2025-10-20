@extends('layouts.app')

@section('title', 'السيرة الذاتية - الموسيقار عبد العزيز ناصر')

@section('styles')
<style>
    .bio-container {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        margin-bottom: 30px;
    }

    .bio-title {
        color: #8B0000;
        font-size: 2.5em;
        font-weight: 700;
        text-align: center;
        margin-bottom: 40px;
        position: relative;
        padding-bottom: 15px;
    }

    .bio-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: #DAA520;
    }

    .bio-content {
        line-height: 2;
        font-size: 1.1em;
        color: #333;
    }

    .bio-section {
        margin-bottom: 30px;
    }

    .bio-section h3 {
        color: #8B0000;
        font-size: 1.5em;
        margin-bottom: 15px;
        border-right: 4px solid #DAA520;
        padding-right: 15px;
    }
</style>
@endsection

@section('content')
<div class="bio-container">
    <h1 class="bio-title">السيرة الذاتية</h1>

    <div class="bio-content">
        <div class="bio-section">
            <h3>نبذة عن الفنان</h3>
            <p>
                الموسيقار عبد العزيز ناصر، أحد رواد الموسيقى العربية الأصيلة،
                ساهم بشكل كبير في إثراء المشهد الفني العربي بإبداعاته المتميزة.
            </p>
        </div>

        <div class="bio-section">
            <h3>المسيرة الفنية</h3>
            <p>
                بدأت رحلته الفنية منذ سنوات طويلة، حيث قدم العديد من الأعمال
                التي لاقت استحسان الجمهور والنقاد على حد سواء.
            </p>
        </div>

        <div class="bio-section">
            <h3>الإنجازات والجوائز</h3>
            <p>
                حصل على العديد من الجوائز والتكريمات تقديراً لمساهماته
                الفنية القيمة في الموسيقى العربية.
            </p>
        </div>
    </div>
</div>
@endsection