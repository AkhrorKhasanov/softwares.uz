@extends('frontend.layout')
@section('title', 'Barcha dasturlar — SoftStore')

@section('content')
<div class="container" style="padding-top:32px;">
    <h1 style="font-size:24px; font-weight:700; margin-bottom:20px;">💾 Barcha dasturlar</h1>

    <form method="GET" action="{{ route('apps.browse') }}" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:24px;">
        <select name="category" onchange="this.form.submit()"
                style="background:var(--bg-card); border:1px solid var(--border); color:var(--text-1); border-radius:8px; padding:9px 14px; font-size:13px;">
            <option value="">Barcha kategoriyalar</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="platform" onchange="this.form.submit()"
                style="background:var(--bg-card); border:1px solid var(--border); color:var(--text-1); border-radius:8px; padding:9px 14px; font-size:13px;">
            <option value="">Barcha platformalar</option>
            <option value="windows" @selected(request('platform')=='windows')>🪟 Windows</option>
            <option value="mac" @selected(request('platform')=='mac')>🍎 macOS</option>
            <option value="linux" @selected(request('platform')=='linux')>🐧 Linux</option>
            <option value="android" @selected(request('platform')=='android')>🤖 Android</option>
            <option value="ios" @selected(request('platform')=='ios')>📱 iOS</option>
            <option value="web" @selected(request('platform')=='web')>🌐 Web</option>
        </select>
        <select name="sort" onchange="this.form.submit()"
                style="background:var(--bg-card); border:1px solid var(--border); color:var(--text-1); border-radius:8px; padding:9px 14px; font-size:13px;">
            <option value="">Eng yangi</option>
            <option value="popular" @selected(request('sort')=='popular')>Eng mashhur</option>
            <option value="rating" @selected(request('sort')=='rating')>Eng yuqori baholangan</option>
        </select>
        @if(request()->anyFilled(['category','platform','sort','license']))
        <a href="{{ route('apps.browse') }}" style="color:var(--text-2); font-size:13px; align-self:center;">✕ Tozalash</a>
        @endif
    </form>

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
            <p style="color:var(--text-2);">Hech narsa topilmadi.</p>
        @endforelse
    </div>

    <div class="pagination">
        {{ $apps->links() }}
    </div>
</div>
@endsection
