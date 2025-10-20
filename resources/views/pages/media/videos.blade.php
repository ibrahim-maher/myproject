@extends('layouts.main')

@section('title', 'الفيديو - الموسيقار عبد العزيز ناصر')

@section('header-content')
<div class="row align-items-center">
    <div class="col-md-4 text-center mb-4 mb-md-0">
        <div class="artist-circle">
            <img src="{{ asset('assets/images/artist.png') }}" alt="الموسيقار عبد العزيز ناصر">
        </div>
    </div>
    <div class="col-md-8">
        <div class="hero-content">
            <h1>الفيديو</h1>
            <p class="lead">
                مقاطع فيديو للموسيقار عبد العزيز ناصر ومقابلات تلفزيونية وأعمال موسيقية.
            </p>
        </div>
    </div>
</div>
@endsection

@section('content')
@include('partials.subnav', [
'title' => 'الفيديو',
])

<div class="content-section">
    @if(isset($videos) && count($videos) > 0)
    <div class="row">
        @foreach($videos as $video)
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="embed-responsive embed-responsive-16by9">
                    {!! $video->embed_code !!}
                </div>
                <div class="card-body">
                    <h4 class="card-title">{{ $video->title }}</h4>
                    <p class="card-text">{{ $video->description }}</p>
                    <p class="text-muted">{{ $video->date }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $videos->links() }}
    </div>
    @else
    <div class="text-center">
        <p>لا توجد مقاطع فيديو متاحة حاليًا.</p>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // أي أكواد جافاسكريبت خاصة بالصفحة
</script>
@endsection