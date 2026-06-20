@extends('frontend.layout')
@section('title', $category->name . ' — SoftStore')

@section('content')
<div class="container" style="padding-top:32px;">
    <h1 style="font-size:24px; font-weight:700; margin-bottom:8px;">
        {{ $category->icon ?? '📁' }} {{ $category->name }}
    </h1>
    @if($category->description)
        <p style="color:var(--text-2); margin-bottom:24px;">{{ $category->description }}</p>
    @else
        <div style="margin-bottom:24px;"></div>
    @endif

    <div class="app-grid">
        @forelse($apps as $app)
        @php $lb = $app->getLicenseBadge(); $pb = $app->getPlatformBadge(); @endphp
        <a href="{{ route('apps.show', $app->slug) }}" class="app-card">
            @if($app->is_featured) <div class="featured-badge">⭐ Tavsiya</div> @endif
            <div class="app-card-icon">
                @if($app->icon)
                    <img src="{{ asset('storage/'.$app->icon) }}" alt="{{ $app->name }}">
                @else 📦 @endif
            </div>
            <div class="app-card-name">{{ $app->name }}</div>
            <div class="app-card-dev">{{ $app->developer ?? '—' }}</div>
            <div class="app-card-desc">{{ $app->short_description }}</div>
            <div class="app-card-footer">
                <span class="app-pill" style="color:{{ $lb['color'] }}">{{ $lb['label'] }}</span>
                <span class="app-pill">{{ $pb['icon'] }}</span>
                <span class="app-card-dl">⬇ {{ number_format($app->download_count) }}</span>
            </div>
        </a>
        @empty
            <p style="color:var(--text-2);">Bu kategoriyada hozircha dasturlar yo'q.</p>
        @endforelse
    </div>

    <div class="pagination">
        {{ $apps->links() }}
    </div>
</div>
@endsection
