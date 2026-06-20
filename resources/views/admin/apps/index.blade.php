@extends('admin.layouts.app')
@section('title', 'Dasturlar')
@section('page-title', '💾 Dasturlar')

@section('content')

<div class="card" style="margin-bottom:16px; padding:16px 20px;">
    <form method="GET" action="{{ route('admin.apps.index') }}"
          style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
        <div>
            <label>Qidirish</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Dastur nomi...">
        </div>
        <div>
            <label>Kategoriya</label>
            <select name="category">
                <option value="">Barchasi</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Platforma</label>
            <select name="platform">
                <option value="">Barchasi</option>
                @foreach(['windows','mac','linux','android','ios','web'] as $p)
                    <option value="{{ $p }}" @selected(request('platform') == $p)>{{ ucfirst($p) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Holat</label>
            <select name="status">
                <option value="">Barchasi</option>
                <option value="active"   @selected(request('status')=='active')>Faol</option>
                <option value="inactive" @selected(request('status')=='inactive')>Yashirin</option>
                <option value="featured" @selected(request('status')=='featured')>Tavsiya</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">🔍 Qidirish</button>
        <a href="{{ route('admin.apps.index') }}" class="btn btn-ghost">Tozalash</a>
        <div style="margin-left:auto;">
            <a href="{{ route('admin.apps.create') }}" class="btn btn-primary">＋ Yangi dastur</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Jami: {{ $apps->total() }} ta dastur</span>
    </div>
    <table>
        <thead>
            <tr>
                <th>Dastur</th>
                <th>Kategoriya</th>
                <th>Platforma</th>
                <th>Versiya</th>
                <th>Yuklamalar</th>
                <th>Holat</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($apps as $app)
            <tr>
                <td>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div class="app-icon">
                            @if($app->icon)
                                <img src="{{ asset('storage/' . $app->icon) }}" alt="">
                            @else 📦 @endif
                        </div>
                        <div>
                            <a href="{{ route('admin.apps.show', $app) }}" style="font-weight:600; font-size:13px; display:block;">{{ $app->name }}</a>
                            <div style="font-size:11px; color:var(--text-2);">{{ $app->developer ?? '—' }}</div>
                        </div>
                    </div>
                </td>
                <td><span class="badge badge-gray">{{ $app->category->name ?? '—' }}</span></td>
                <td>
                    @php $pb = $app->getPlatformBadge(); @endphp
                    <span style="font-size:16px;">{{ $pb['icon'] }}</span>
                    <span style="font-size:12px; color:var(--text-2);">{{ $pb['label'] }}</span>
                </td>
                <td style="font-family:'JetBrains Mono',monospace; font-size:12px; color:var(--text-2);">
                    {{ $app->version ?? '—' }}
                </td>
                <td><span class="badge badge-blue">⬇ {{ number_format($app->download_count) }}</span></td>
                <td>
                    <div style="display:flex; gap:4px; flex-direction:column;">
                        @if($app->is_active)
                            <span class="badge badge-green">Faol</span>
                        @else
                            <span class="badge badge-red">Yashirin</span>
                        @endif
                        @if($app->is_featured)
                            <span class="badge badge-yellow">⭐ Tavsiya</span>
                        @endif
                    </div>
                </td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <a href="{{ route('admin.apps.show', $app) }}" class="btn btn-ghost btn-sm">👁</a>
                        <a href="{{ route('admin.apps.edit', $app) }}" class="btn btn-ghost btn-sm">✏️</a>
                        <form action="{{ route('admin.apps.toggle', $app) }}" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button class="btn btn-ghost btn-sm">{{ $app->is_active ? '⏸' : '▶️' }}</button>
                        </form>
                        <form action="{{ route('admin.apps.destroy', $app) }}" method="POST"
                              onsubmit="return confirm('{{ $app->name }} ni o\'chirasizmi?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">🗑</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center; padding:40px; color:var(--text-2);">Hech qanday dastur topilmadi</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($apps->hasPages())
    <div class="pagination">
        {{ $apps->links() }}
    </div>
    @endif
</div>
@endsection
