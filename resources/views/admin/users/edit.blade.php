@extends('admin.layouts.app')
@section('title', 'Foydalanuvchini tahrirlash')
@section('page-title', '✏️ Tahrirlash')

@section('content')
<div style="max-width:480px;">
    <div class="card" style="padding:24px;">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Ism *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>Yangi parol (ixtiyoriy)</label>
                    <input type="password" name="password">
                </div>
                <div class="form-group">
                    <label>Tasdiqlash</label>
                    <input type="password" name="password_confirmation">
                </div>
            </div>
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_admin" value="1" @checked($user->is_admin) style="width:auto;">
                    Admin huquqi
                </label>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
                <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">Bekor qilish</a>
                <button type="submit" class="btn btn-primary">💾 Saqlash</button>
            </div>
        </form>
    </div>
</div>
@endsection
