@extends('admin.layouts.app')
@section('title', 'Yangi foydalanuvchi')
@section('page-title', '➕ Yangi foydalanuvchi')

@section('content')
<div style="max-width:480px;">
    <div class="card" style="padding:24px;">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Ism *</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>Parol *</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Parolni tasdiqlash *</label>
                    <input type="password" name="password_confirmation" required>
                </div>
            </div>
            <div class="form-group">
                <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                    <input type="checkbox" name="is_admin" value="1" style="width:auto;">
                    Admin huquqi berish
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
