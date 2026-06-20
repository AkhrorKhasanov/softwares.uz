@extends('admin.layouts.app')
@section('title', 'Statistika')
@section('page-title', '📈 Statistika')

@section('content')

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
    <div class="card">
        <div class="card-header"><span class="card-title">🖥️ Platformalar bo'yicha</span></div>
        <table>
            <thead><tr><th>Platforma</th><th>Dasturlar</th><th style="text-align:right;">Yuklamalar</th></tr></thead>
            <tbody>
                @forelse($platforms as $p)
                <tr>
                    <td style="text-transform:capitalize;">{{ $p->platform }}</td>
                    <td>{{ $p->count }}</td>
                    <td style="text-align:right;"><span class="badge badge-blue">{{ number_format($p->downloads ?? 0) }}</span></td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center; padding:20px; color:var(--text-2);">Ma'lumot yo'q</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">🔑 Litsenziyalar bo'yicha</span></div>
        <table>
            <thead><tr><th>Litsenziya</th><th style="text-align:right;">Dasturlar soni</th></tr></thead>
            <tbody>
                @forelse($licenses as $l)
                <tr>
                    <td style="text-transform:capitalize;">{{ $l->license }}</td>
                    <td style="text-align:right;">{{ $l->count }}</td>
                </tr>
                @empty
                <tr><td colspan="2" style="text-align:center; padding:20px; color:var(--text-2);">Ma'lumot yo'q</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">🏆 Top 20 yuklab olingan dasturlar</span></div>
    <table>
        <thead>
            <tr><th>#</th><th>Dastur</th><th>Kategoriya</th><th style="text-align:right;">Yuklamalar</th></tr>
        </thead>
        <tbody>
            @forelse($topDownloaded as $i => $app)
            <tr>
                <td style="color:var(--text-2);">{{ $i+1 }}</td>
                <td><a href="{{ route('admin.apps.show', $app) }}" style="font-weight:500;">{{ $app->name }}</a></td>
                <td style="color:var(--text-2); font-size:12px;">{{ $app->category->name ?? '—' }}</td>
                <td style="text-align:right;"><span class="badge badge-green">{{ number_format($app->download_count) }}</span></td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center; padding:20px; color:var(--text-2);">Ma'lumot yo'q</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
