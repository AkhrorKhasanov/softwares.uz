@extends('admin.layouts.app')
@section('title', $app->name)
@section('page-title', '💾 ' . $app->name)

@section('content')
<div style="display:flex; gap:16px; align-items:center; margin-bottom:20px;">
    <a href="{{ route('admin.apps.index') }}" class="btn btn-ghost btn-sm">← Orqaga</a>
    <div style="flex:1;"></div>
    <a href="{{ route('apps.show', $app->slug) }}" target="_blank" class="btn btn-ghost btn-sm">🌐 Saytda ko'rish</a>
    <a href="{{ route('admin.apps.edit', $app) }}" class="btn btn-primary btn-sm">✏️ Tahrirlash</a>
</div>

<div style="display:grid; grid-template-columns: 1fr 320px; gap:16px;">
    <div>
        {{-- App Info Card --}}
        <div class="card" style="padding:24px; margin-bottom:16px;">
            <div style="display:flex; gap:16px; margin-bottom:20px;">
                <div class="app-icon" style="width:64px; height:64px; font-size:28px;">
                    @if($app->icon)
                        <img src="{{ asset('storage/'.$app->icon) }}" alt="">
                    @else 📦 @endif
                </div>
                <div>
                    <h2 style="font-size:18px; font-weight:700;">{{ $app->name }}</h2>
                    <div style="color:var(--text-2); font-size:13px;">{{ $app->developer ?? '—' }} • {{ $app->category->name }}</div>
                </div>
            </div>
            <p style="color:var(--text-2); font-size:13px; line-height:1.6;">{{ $app->short_description }}</p>
        </div>

        {{-- Versions Management --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">📦 Versiyalar ({{ $app->versions->count() }})</span>
                <div class="card-actions">
                    <button class="btn btn-primary btn-sm" onclick="document.getElementById('add-version-form').style.display='block'">
                        ＋ Versiya qo'shish
                    </button>
                </div>
            </div>

            <div id="add-version-form" style="display:none; padding:20px; border-bottom:1px solid var(--border); background:var(--bg-base);">
                <form action="{{ route('admin.apps.versions.store', $app) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid-2" style="margin-bottom:14px;">
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Versiya raqami *</label>
                            <input type="text" name="version" placeholder="2.0.0" required>
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label>Changelog</label>
                            <input type="text" name="changelog" placeholder="Nimalar o'zgardi...">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Fayl *</label>
                        <input type="file" name="file" required>
                    </div>
                    <div style="display:flex; gap:8px; justify-content:flex-end;">
                        <button type="button" class="btn btn-ghost btn-sm"
                                onclick="document.getElementById('add-version-form').style.display='none'">Bekor qilish</button>
                        <button type="submit" class="btn btn-primary btn-sm">💾 Qo'shish</button>
                    </div>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Versiya</th>
                        <th>Hajm</th>
                        <th>Yuklamalar</th>
                        <th>Sana</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($app->versions as $ver)
                    <tr>
                        <td style="font-family:'JetBrains Mono',monospace; font-weight:600;">v{{ $ver->version }}</td>
                        <td style="color:var(--text-2); font-size:12px;">{{ $ver->getFormattedSize() }}</td>
                        <td><span class="badge badge-blue">{{ number_format($ver->download_count) }}</span></td>
                        <td style="color:var(--text-2); font-size:12px;">{{ $ver->released_at?->format('d.m.Y') }}</td>
                        <td>
                            <form action="{{ route('admin.apps.versions.destroy', [$app, $ver]) }}" method="POST"
                                  onsubmit="return confirm('Versiyani o\'chirasizmi?')" style="display:inline;">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">🗑</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center; padding:20px; color:var(--text-2);">Versiyalar yo'q</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sidebar Stats --}}
    <div>
        <div class="card" style="padding:20px; margin-bottom:16px;">
            <div class="section-title" style="font-size:12px; text-transform:uppercase; color:var(--text-2); margin-bottom:14px;">Statistika</div>
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <span style="color:var(--text-2); font-size:13px;">Yuklamalar</span>
                <strong>{{ number_format($app->download_count) }}</strong>
            </div>
            <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                <span style="color:var(--text-2); font-size:13px;">Ko'rishlar</span>
                <strong>{{ number_format($app->view_count) }}</strong>
            </div>
            <div style="display:flex; justify-content:space-between;">
                <span style="color:var(--text-2); font-size:13px;">Qo'shilgan</span>
                <strong style="font-size:12px;">{{ $app->created_at->format('d.m.Y') }}</strong>
            </div>
        </div>

        <div class="card" style="padding:20px;">
            <div class="section-title" style="font-size:12px; text-transform:uppercase; color:var(--text-2); margin-bottom:14px;">Holat</div>
            <form action="{{ route('admin.apps.toggle', $app) }}" method="POST" style="margin-bottom:8px;">
                @csrf @method('PATCH')
                <button class="btn {{ $app->is_active ? 'btn-danger' : 'btn-primary' }} btn-sm" style="width:100%; justify-content:center;">
                    {{ $app->is_active ? '⏸ Yashirish' : '▶️ Faollashtirish' }}
                </button>
            </form>
            <form action="{{ route('admin.apps.featured', $app) }}" method="POST">
                @csrf @method('PATCH')
                <button class="btn btn-ghost btn-sm" style="width:100%; justify-content:center;">
                    {{ $app->is_featured ? '⭐ Tavsiyadan olib tashlash' : '⭐ Tavsiyaga qo\'shish' }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
