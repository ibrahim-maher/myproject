@extends('layouts.main')

@section('title', 'الموسيقار عبد العزيز ناصر - الصفحة الرئيسية')

@section('header-content')
<div class="row align-items-center">
    <div class="col-md-6 text-center mb-4 mb-md-0">
        <div class="artist-circle-main">
            <img src="{{ asset('assets/images/artist.png') }}" alt="الموسيقار عبد العزيز ناصر">
        </div>
    </div>
    <div class="col-md-6">
        <div class="hero-content">
            <h1>الموسيقار عبد العزيز ناصر</h1>
            <p class="lead">
                أحد أبرز رموز الفن القطري والخليجي المعاصر، وأحد أهم الملحنين العرب الذين تركوا بصمة واضحة في الموسيقى العربية.
            </p>
            <div class="mt-4">
                <a href="{{ route('biography') }}" class="work-button">
                    <i class="fas fa-user-circle me-2"></i> السيرة الذاتية
                </a>
                <a href="{{ route('award') }}" class="work-button">
                    <i class="fas fa-award me-2"></i> جائزة الدولة التقديرية
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="customCssMainWrapper">
    <div class="customCssHeroCircle">
        <img src="{{ asset('assets/images/artist.png') }}" alt="الموسيقار عبد العزيز ناصر">
    </div>

    <!-- أزرار حول الدائرة المركزية -->
    <a href="{{ route('biography') }}" class="customCssNavButton customCssBtnTop">
        السيرة الذاتية
    </a>
    <a href="{{ route('award') }}" class="customCssNavButton customCssBtnRight">
        جائزة الدولة التقديرية
    </a>
    <a href="{{ route('journalism.local') }}" class="customCssNavButton customCssBtnBottomRight">
        الصحافة المحلية
    </a>
    <a href="{{ route('journalism.arabic') }}" class="customCssNavButton customCssBtnBottomLeft">
        الصحافة العربية
    </a>
    <a href="{{ route('videos') }}" class="customCssNavButton customCssBtnLeft">
        الفيديو
    </a>
</div>

<div class="content-section">
    <h2 class="text-center mb-4">نبذة عن الموسيقار</h2>
    <div class="row">
        <div class="col-md-12">
            <p>
                ولد الموسيقار عبد العزيز ناصر في دولة قطر، وبدأت علاقته بالموسيقى منذ الصغر. درس الموسيقى بشكل أكاديمي
                ليصبح فيما بعد أحد أهم الملحنين في الخليج العربي والوطن العربي.
            </p>
            <p>
                لحن العديد من الأغاني الوطنية والعاطفية التي أصبحت جزءًا من التراث الفني القطري والخليجي، ومن أشهرها
                النشيد الوطني القطري الذي يعتبر من أهم إنجازاته الفنية.
            </p>
            <p>
                تميزت أعمال الموسيقار عبد العزيز ناصر بالأصالة والابتكار، حيث مزج بين الأنماط الموسيقية التقليدية الخليجية
                والأساليب الموسيقية الحديثة، مما أعطى أعماله طابعًا مميزًا وفريدًا.
            </p>
        </div>
    </div>
    <div class="text-center mt-4">
        <a href="{{ route('biography') }}" class="work-button">
            <i class="fas fa-info-circle me-2"></i> اقرأ المزيد عن السيرة الذاتية
        </a>
    </div>
</div>
@endsection