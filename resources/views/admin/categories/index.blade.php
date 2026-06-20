@extends('admin.layouts.app')
@section('title', 'Kategoriyalar')
@section('page-title', '🗂️ Kategoriyalar')

@section('content')
<div style="display:flex; justify-content:flex-end; margin-bottom:16px;">
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">＋ Yangi kategoriya</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Kategoriya</th>
                <th>Slug</th>
                <th>Dasturlar</th>
                <th>Holat</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $cat)
            <tr>
                <td>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <span style="font-size:22px;">{{ $cat->icon ?? '📁' }}</span>
                        <div>
                            <div style="font-weight:600;">{{ $cat->name }}</div>
                            <div style="font-size:11px; color:var(--text-2);">{{ $cat->description }}</div>
                        </div>
                    </div>
                </td>
                <td style="font-family:'JetBrains Mono',monospace; font-size:12px; color:var(--text-2);">
                    {{ $cat->slug }}
                </td>
                <td><span class="badge badge-blue">{{ $cat->apps_count }} dastur</span></td>
                <td>
                    @if($cat->is_active)
                        <span class="badge badge-green">Faol</span>
                    @else
                        <span class="badge badge-gray">Yashirin</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-ghost btn-sm">✏️</a>
                        <form action="{{ route('admin.categories.toggle', $cat) }}" method="POST" style="display:inline;">
                            @csrf @method('PATCH')
                            <button class="btn btn-ghost btn-sm">{{ $cat->is_active ? '⏸' : '▶️' }}</button>
                        </form>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST"
                              onsubmit="return confirm('O\'chirishni tasdiqlaysizmi?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">🗑</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center; padding:30px; color:var(--text-2);">Kategoriyalar yo'q</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
