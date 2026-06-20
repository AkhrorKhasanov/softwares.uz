@extends('frontend.layout')
@section('title', 'SoftStore — Dastur va ilovalar yuklab olish')

@section('content')

<div class="hero">
    <div class="hero-eyebrow">✨ Ishonchli dasturlar do'koni</div>
    <h1>Eng yaxshi dasturlarni<br><span class="grad">bepul yuklab oling</span></h1>
    <p>Minglab tekshirilgan dastur va ilovalar. Windows, Mac, Linux, Android va iOS uchun.</p>
    <form action="{{ route('apps.search') }}" method="GET" class="hero-search">
        <input type="text" name="q" placeholder="VLC, Telegram, VS Code, Photoshop...">
        <button type="submit">Qidirish →</button>
    </form>
    <div class="hero-stats">
        <div><strong>{{ \App\Models\App::where('is_active',true)->count() }}+</strong> Dasturlar</div>
        <div><strong>{{ number_format(\App\Models\App::sum('download_count')) }}+</strong> Yuklamalar</div>
        <div><strong>{{ \App\Models\Category::where('is_active',true)->count() }}</strong> Kategoriya</div>
    </div>
</div>

<div class="container">

    <div class="category-pills">
        <a href="{{ route('apps.browse') }}" class="cat-pill active">🏠 Barchasi</a>
        @foreach($categories as $cat)
        <a href="{{ route('apps.category', $cat->slug) }}" class="cat-pill">
            {{ $cat->icon ?? '📁' }} {{ $cat->name }}
            <span class="count">{{ $cat->active_apps_count }}</span>
        </a>
        @endforeach
    </div>

    @if($featured->count())
    <div class="section">
        <div class="section-header">
            <h2>⭐ Tavsiya etilgan</h2>
            <a href="{{ route('apps.browse') }}">Barchasi →</a>
        </div>
        <div class="featured-grid">
            @foreach($featured->take(3) as $app)
            @php $version = $app->versions()->where('is_active',true)->first(); @endphp
            <div class="featured-card">
                <div class="featured-card-top">
                    <div class="featured-card-icon">
                        @if($app->icon)
                            <img src="{{ asset('storage/'.$app->icon) }}" alt="{{ $app->name }}">
                        @else 📦 @endif
                    </div>
                    <div>
                        <div class="featured-card-name">{{ $app->name }}</div>
                        <div class="featured-card-dev">{{ $app->developer ?? $app->category->name }}</div>
                    </div>
                </div>
                <div class="featured-card-desc">{{ $app->short_description }}</div>
                <div style="display:flex; align-items:center; gap:10px;">
                    @if($version)
                    <a href="{{ route('apps.download', [$app->slug, $version->id]) }}" class="btn-download">⬇ Yuklab olish</a>
                    @endif
                    <a href="{{ route('apps.show', $app->slug) }}" style="font-size:13px; color:var(--text-2);">Batafsil →</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="section">
        <div class="section-header">
            <h2>🆕 Yangi qo'shilgan</h2>
            <a href="{{ route('apps.browse') }}">Barchasi →</a>
        </div>
        <div class="app-grid">
            @forelse($newest as $app)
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
                <p style="color:var(--text-2);">Hozircha dasturlar yo'q.</p>
            @endforelse
        </div>
    </div>

    <div class="section">
        <div class="section-header">
            <h2>🔥 Ommabop dasturlar</h2>
            <a href="{{ route('apps.browse') }}?sort=popular">Barchasi →</a>
        </div>
        <div class="app-grid">
            @forelse($popular as $app)
            @php $lb = $app->getLicenseBadge(); $pb = $app->getPlatformBadge(); @endphp
            <a href="{{ route('apps.show', $app->slug) }}" class="app-card">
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
                <p style="color:var(--text-2);">Hozircha dasturlar yo'q.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
