@extends('admin.layouts.app')
@section('title', 'Yangi kategoriya')
@section('page-title', '➕ Yangi kategoriya')

@section('content')
<div style="max-width:540px;">
    <div class="card" style="padding:24px;">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nomi *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Masalan: Multimedia" required>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>Icon (emoji)</label>
                    <input type="text" name="icon" value="{{ old('icon') }}" placeholder="🎵" maxlength="10">
                </div>
                <div class="form-group">
                    <label>Rang</label>
                    <input type="text" name="color" value="{{ old('color', '#6366f1') }}" placeholder="#6366f1">
                </div>
            </div>
            <div class="form-group">
                <label>Tavsif</label>
                <textarea name="description" rows="3" placeholder="Qisqacha tavsif...">{{ old('description') }}</textarea>
            </div>
            <div class="form-group">
                <label>Tartib raqami</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}">
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Bekor qilish</a>
                <button type="submit" class="btn btn-primary">💾 Saqlash</button>
            </div>
        </form>
    </div>
</div>
@endsection
