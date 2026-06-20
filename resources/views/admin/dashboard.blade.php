@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('page-title', '📊 Dashboard')

@section('content')

<div class="stat-grid">
    <div class="stat-card stat-blue">
        <div class="stat-label">Jami dasturlar</div>
        <div class="stat-value">{{ number_format($stats['total_apps']) }}</div>
        <div class="stat-sub">{{ $stats['active_apps'] }} faol</div>
        <div class="stat-icon">💾</div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Jami yuklamalar</div>
        <div class="stat-value">{{ number_format($stats['total_downloads']) }}</div>
        <div class="stat-sub">Bugun: +{{ number_format($stats['downloads_today']) }}</div>
        <div class="stat-icon">⬇️</div>
    </div>
    <div class="stat-card stat-yellow">
        <div class="stat-label">Bu hafta yuklamalar</div>
        <div class="stat-value">{{ number_format($stats['downloads_week']) }}</div>
        <div class="stat-sub">So'nggi 7 kun</div>
        <div class="stat-icon">📅</div>
    </div>
    <div class="stat-card stat-red">
        <div class="stat-label">Kategoriyalar</div>
        <div class="stat-value">{{ number_format($stats['total_categories']) }}</div>
        <div class="stat-sub">Faol kategoriyalar</div>
        <div class="stat-icon">🗂️</div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 340px; gap:16px; margin-bottom:16px;">

    <div class="card">
        <div class="card-header">
            <span class="card-title">📈 Yuklamalar dinamikasi (30 kun)</span>
        </div>
        <div style="padding:20px;">
            <canvas id="downloadsChart" height="80"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">🗂️ Kategoriyalar</span>
        </div>
        <div style="overflow-y:auto; max-height:280px;">
            @foreach($categoryStats as $cat)
            <div style="display:flex;align-items:center;gap:12px; padding:10px 16px; border-bottom:1px solid var(--border);">
                <span style="font-size:20px;">{{ $cat->icon ?? '📁' }}</span>
                <div style="flex:1;">
                    <div style="font-weight:500; font-size:13px;">{{ $cat->name }}</div>
                    <div style="font-size:11px; color:var(--text-2);">{{ $cat->total_apps }} dastur</div>
                </div>
                <span class="badge badge-blue">{{ number_format($cat->apps_sum_download_count ?? 0) }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px;">

    <div class="card">
        <div class="card-header">
            <span class="card-title">🏆 Eng ko'p yuklanganlar</span>
        </div>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Dastur</th>
                    <th style="text-align:right;">Yuklamalar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['top_apps'] as $i => $app)
                <tr>
                    <td style="color:var(--text-2); font-size:12px;">{{ $i+1 }}</td>
                    <td>
                        <a href="{{ route('admin.apps.show', $app) }}" style="font-weight:500;">{{ $app->name }}</a>
                    </td>
                    <td style="text-align:right;">
                        <span class="badge badge-green">{{ number_format($app->download_count) }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center; padding:20px; color:var(--text-2);">Hozircha yo'q</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">🆕 So'nggi qo'shilgan</span>
            <div class="card-actions">
                <a href="{{ route('admin.apps.index') }}" class="btn btn-ghost btn-sm">Barchasi</a>
            </div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Dastur</th>
                    <th>Kategoriya</th>
                    <th>Holat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats['recent_apps'] as $app)
                <tr>
                    <td>
                        <div style="display:flex; align-items:center; gap:10px;">
                            <div class="app-icon" style="width:32px;height:32px;font-size:16px;">
                                @if($app->icon)
                                    <img src="{{ asset('storage/' . $app->icon) }}" alt="">
                                @else 📦 @endif
                            </div>
                            <a href="{{ route('admin.apps.show', $app) }}" style="font-weight:500; font-size:13px;">{{ $app->name }}</a>
                        </div>
                    </td>
                    <td style="color:var(--text-2); font-size:12px;">{{ $app->category->name ?? '—' }}</td>
                    <td>
                        @if($app->is_active)
                            <span class="badge badge-green">Faol</span>
                        @else
                            <span class="badge badge-gray">Yashirin</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" style="text-align:center; padding:20px; color:var(--text-2);">Hozircha yo'q</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
const chartData = @json($downloadsChart);
const labels = chartData.map(d => d.date);
const values = chartData.map(d => d.count);

const ctx = document.getElementById('downloadsChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels,
        datasets: [{
            label: 'Yuklamalar',
            data: values,
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99,102,241,0.08)',
            borderWidth: 2,
            pointRadius: 3,
            pointBackgroundColor: '#6366f1',
            fill: true,
            tension: 0.4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9090b0', font: { size: 11 } } },
            y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#9090b0', font: { size: 11 } }, beginAtZero: true }
        }
    }
});
</script>
@endpush
