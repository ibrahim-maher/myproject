@extends('layouts.main')

@section('title', 'سجل الزوار - الموسيقار عبد العزيز ناصر')

@section('header-content')
<div class="row align-items-center">
    <div class="col-md-4 text-center mb-4 mb-md-0">
        <div class="artist-circle">
            <img src="{{ asset('assets/images/artist.png') }}" alt="الموسيقار عبد العزيز ناصر">
        </div>
    </div>
    <div class="col-md-8">
        <div class="hero-content">
            <h1>سجل الزوار</h1>
            <p class="lead">
                شاركنا تعليقك أو انطباعك عن الموسيقار عبد العزيز ناصر وأعماله الفنية.
            </p>
        </div>
    </div>
</div>
@endsection

@section('content')
@include('partials.subnav', [
'title' => 'سجل الزوار',
])

<div class="content-section">
    <div class="row mb-5">
        <div class="col-md-8 mx-auto">
            <h2 class="text-center mb-4">إضافة تعليق جديد</h2>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
            </div>
            @endif

            <form action="{{ route('guestbook.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="name" class="form-label">الاسم</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label">البريد الإلكتروني</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="mb-4">
                    <label for="country" class="form-label">الدولة</label>
                    <select class="form-select form-control" id="country" name="country" required>
                        <option value="" selected disabled>اختر الدولة</option>
                        <option value="قطر" {{ old('country') == 'قطر' ? 'selected' : '' }}>قطر</option>
                        <option value="السعودية" {{ old('country') == 'السعودية' ? 'selected' : '' }}>السعودية</option>
                        <option value="الإمارات" {{ old('country') == 'الإمارات' ? 'selected' : '' }}>الإمارات</option>
                        <option value="الكويت" {{ old('country') == 'الكويت' ? 'selected' : '' }}>الكويت</option>
                        <option value="البحرين" {{ old('country') == 'البحرين' ? 'selected' : '' }}>البحرين</option>
                        <option value="عمان" {{ old('country') == 'عمان' ? 'selected' : '' }}>عمان</option>
                        <option value="مصر" {{ old('country') == 'مصر' ? 'selected' : '' }}>مصر</option>
                        <option value="أخرى" {{ old('country') == 'أخرى' ? 'selected' : '' }}>أخرى</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="message" class="form-label">التعليق</label>
                    <textarea class="form-control" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-5 py-2">إرسال التعليق</button>
                </div>
            </form>
        </div>
    </div>

    <hr class="my-5">

    <h2 class="text-center mb-4">تعليقات الزوار</h2>

    @if(isset($comments) && count($comments) > 0)
    <div class="row">
        @foreach($comments as $comment)
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $comment->name }}</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ $comment->country }}</h6>
                    <p class="card-text">{{ $comment->message }}</p>
                    <p class="card-text"><small class="text-muted">{{ $comment->created_at->format('Y-m-d') }}</small></p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $comments->links() }}
    </div>
    @else
    <div class="text-center">
        <p>لا توجد تعليقات حتى الآن. كن أول من يترك تعليقًا!</p>
    </div>
    @endif
</div>
@endsection