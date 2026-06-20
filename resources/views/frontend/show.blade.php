@extends('frontend.layout')
@section('title', $app->name . ' — SoftStore')

@section('content')
<div class="container" style="max-width:900px; padding-top:32px; padding-bottom:60px;">

    <div style="font-size:13px; color:var(--text-2); margin-bottom:24px;">
        <a href="{{ route('home') }}" style="color:var(--text-2);">Bosh sahifa</a>
        <span style="margin:0 8px;">›</span>
        <a href="{{ route('apps.category', $app->category->slug) }}" style="color:var(--text-2);">{{ $app->category->name }}</a>
        <span style="margin:0 8px;">›</span>
        <span>{{ $app->name }}</span>
    </div>

    <div style="display:flex; gap:24px; align-items:flex-start; margin-bottom:32px; flex-wrap:wrap;">
        <div style="width:100px; height:100px; border-radius:22px;
                    background:linear-gradient(135deg,var(--accent),var(--accent2));
                    display:flex;align-items:center;justify-content:center;font-size:48px;
                    flex-shrink:0; overflow:hidden;">
            @if($app->icon)
                <img src="{{ asset('storage/'.$app->icon) }}" alt="{{ $app->name }}" style="width:100%;height:100%;object-fit:cover;">
            @else 📦 @endif
        </div>
        <div style="flex:1;">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px; flex-wrap:wrap;">
                <h1 style="font-size:28px; font-weight:800; letter-spacing:-1px;">{{ $app->name }}</h1>
                @if($app->is_verified)
                    <span style="background:rgba(34,197,94,0.15);color:#22c55e;font-size:11px;font-weight:700;padding:3px 8px;border-radius:6px;">✅ Tasdiqlangan</span>
                @endif
                @if($app->is_featured)
                    <span style="background:linear-gradient(135deg,#f59e0b,#ef4444);color:#fff;font-size:11px;font-weight:700;padding:3px 8px;border-radius:6px;">⭐ Tavsiya</span>
                @endif
            </div>
            <div style="color:var(--text-2);margin-bottom:12px;">
                {{ $app->developer ?? $app->category->name }} •
                @php $pb = $app->getPlatformBadge(); $lb = $app->getLicenseBadge(); @endphp
                {{ $pb['icon'] }} {{ $pb['label'] }} •
                <span style="color:{{ $lb['color'] }};">{{ $lb['label'] }}</span>
            </div>
            <div style="color:var(--text-2); font-size:15px; max-width:520px; line-height:1.5;">
                {{ $app->short_description }}
            </div>
        </div>
    </div>

    @php $latestVersion = $app->versions->first(); @endphp
    @if($latestVersion)
    <div style="background:rgba(99,102,241,0.08); border:1px solid rgba(99,102,241,0.3);
                border-radius:14px; padding:20px 24px; margin-bottom:32px;
                display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
        <div>
            <div style="font-size:13px; color:var(--text-2);">Joriy versiya</div>
            <div style="font-size:20px; font-weight:700; font-family:'JetBrains Mono',monospace;">v{{ $latestVersion->version }}</div>
        </div>
        <div>
            <div style="font-size:13px; color:var(--text-2);">Fayl hajmi</div>
            <div style="font-weight:600;">{{ $app->getFormattedSize() }}</div>
        </div>
        <div>
            <div style="font-size:13px; color:var(--text-2);">Yuklamalar</div>
            <div style="font-weight:600;">{{ number_format($app->download_count) }}</div>
        </div>
        <div style="margin-left:auto;">
            <a href="{{ route('apps.download', [$app->slug, $latestVersion->id]) }}" class="btn-download" style="font-size:15px; padding:12px 24px;">
                ⬇ Yuklab olish
            </a>
        </div>
    </div>
    @endif

    @if($app->screenshots && count($app->screenshots))
    <div style="margin-bottom:32px;">
        <h2 style="font-size:16px;font-weight:700;margin-bottom:14px;">📸 Skrinshotlar</h2>
        <div style="display:flex;gap:10px;overflow-x:auto;padding-bottom:8px;">
            @foreach($app->screenshots as $shot)
            <img src="{{ asset('storage/'.$shot) }}" alt="Screenshot"
                 style="height:180px;border-radius:10px;border:1px solid var(--border);flex-shrink:0;cursor:zoom-in;"
                 onclick="openLightbox('{{ asset('storage/'.$shot) }}')">
            @endforeach
        </div>
    </div>
    @endif

    <div style="margin-bottom:32px;">
        <h2 style="font-size:16px;font-weight:700;margin-bottom:14px;">📋 Tavsif</h2>
        <div style="color:var(--text-2);line-height:1.8;font-size:14px;">
            {!! nl2br(e($app->description)) !!}
        </div>
    </div>

    @if($app->versions->count() > 1)
    <div style="margin-bottom:32px;">
        <h2 style="font-size:16px;font-weight:700;margin-bottom:14px;">📦 Versiyalar tarixi</h2>
        @foreach($app->versions as $ver)
        <div style="border:1px solid var(--border);border-radius:10px;padding:14px 18px;margin-bottom:8px;display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
            <div>
                <div style="font-family:'JetBrains Mono',monospace;font-weight:700;font-size:14px;">v{{ $ver->version }}</div>
                @if($ver->changelog)
                <div style="font-size:12px;color:var(--text-2);margin-top:3px;">{{ $ver->changelog }}</div>
                @endif
            </div>
            <div style="font-size:12px;color:var(--text-2);">{{ $ver->released_at?->format('d.m.Y') }}</div>
            <div style="margin-left:auto;">
                <a href="{{ route('apps.download', [$app->slug, $ver->id]) }}" style="font-size:12px;color:var(--accent);">⬇ Yuklab olish</a>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    @if($related->count())
    <div>
        <h2 style="font-size:16px;font-weight:700;margin-bottom:14px;">🔗 O'xshash dasturlar</h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;">
            @foreach($related as $rel)
            <a href="{{ route('apps.show', $rel->slug) }}" class="app-card" style="padding:14px;">
                <div style="font-size:11px;color:var(--text-2);margin-bottom:4px;">{{ $rel->category->name }}</div>
                <div style="font-weight:600;font-size:13px;">{{ $rel->name }}</div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>

<div id="lightbox" onclick="this.style.display='none'"
     style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.9);z-index:999;align-items:center;justify-content:center;cursor:zoom-out;">
    <img id="lightbox-img" src="" style="max-width:90vw;max-height:90vh;border-radius:10px;">
</div>
<script>
function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').style.display = 'flex';
}
</script>
@endsection
