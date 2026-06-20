@extends('admin.layouts.app')
@section('title', 'Foydalanuvchilar')
@section('page-title', '👥 Foydalanuvchilar')

@section('content')
<div style="display:flex; justify-content:flex-end; margin-bottom:16px;">
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">＋ Yangi foydalanuvchi</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Ism</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Ro'yxatdan o'tgan</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div class="user-avatar" style="background:linear-gradient(135deg,#6366f1,#8b5cf6); width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <span style="font-weight:500;">{{ $user->name }}</span>
                    </div>
                </td>
                <td style="color:var(--text-2); font-size:13px;">{{ $user->email }}</td>
                <td>
                    @if($user->is_admin)
                        <span class="badge badge-yellow">👑 Admin</span>
                    @else
                        <span class="badge badge-gray">Foydalanuvchi</span>
                    @endif
                </td>
                <td style="color:var(--text-2); font-size:12px;">{{ $user->created_at->format('d.m.Y') }}</td>
                <td>
                    <div style="display:flex; gap:6px;">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-ghost btn-sm">✏️</a>
                        @if($user->id !== auth()->id())
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                              onsubmit="return confirm('O\'chirishni tasdiqlaysizmi?')" style="display:inline;">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">🗑</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center; padding:30px; color:var(--text-2);">Foydalanuvchilar yo'q</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
