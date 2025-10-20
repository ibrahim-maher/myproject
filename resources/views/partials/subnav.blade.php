<div class="subnav">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h1 class="mb-4">{{ isset($title) ? $title : 'الموسيقار عبد العزيز ناصر' }}</h1>

            <div class="subnav-buttons mt-3 mb-4">
                @if(isset($buttons) && is_array($buttons))
                @foreach($buttons as $button)
                <a href="{{ $button['url'] }}" class="work-button">{{ $button['text'] }}</a>
                @endforeach
                @endif
            </div>
        </div>
    </div>
</div>