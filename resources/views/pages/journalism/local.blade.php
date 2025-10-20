@extends('layouts.main')

@section('title', 'الصحافة المحلية - الموسيقار عبد العزيز ناصر')

@section('header-content')
<div class="row align-items-center">
    <div class="col-md-4 text-center mb-4 mb-md-0">
        <div class="artist-circle">
            <img src="{{ asset('assets/images/artist.png') }}" alt="الموسيقار عبد العزيز ناصر">
        </div>
    </div>
    <div class="col-md-8">
        <div class="hero-content">
            <h1>الصحافة المحلية</h1>
            <p class="lead">
                مقالات ومقابلات صحفية مع الموسيقار عبد العزيز ناصر في الصحافة المحلية القطرية.
            </p>
        </div>
    </div>
</div>
@endsection

@section('content')
@include('partials.subnav', [
'title' => 'الصحافة المحلية',
])

<div class="content-section">
    @if(isset($articles) && count($articles) > 0)
    @foreach($articles as $article)
    <div class="row d-flex align-center des">
        <div class="col-12">
            <h3>{{ $article->newspaper }}</h3>
            <h5>{{ $article->date }}</h5>
            <h4>{{ $article->description }}</h4>
            <a href="{{ $article->file }}"> ... اقرأ المزيد </a>
        </div>
    </div>
    @endforeach

    <div class="mt-4 d-flex justify-content-center">
        {{ $articles->links() }}
    </div>
    @else
    <div class="text-center">
        <p>لا توجد مقالات صحفية متاحة حاليًا.</p>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // أي أكواد جافاسكريبت خاصة بالصفحة
</script>
@endsection