@extends('admin.layouts.app')
@section('title', 'Kategoriyani tahrirlash')
@section('page-title', '✏️ Tahrirlash')

@section('content')
<div style="max-width:540px;">
    <div class="card" style="padding:24px;">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Nomi *</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>Icon (emoji)</label>
                    <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" maxlength="10">
                </div>
                <div class="form-group">
                    <label>Rang</label>
                    <input type="text" name="color" value="{{ old('color', $category->color) }}">
                </div>
            </div>
            <div class="form-group">
                <label>Tavsif</label>
                <textarea name="description" rows="3">{{ old('description', $category->description) }}</textarea>
            </div>
            <div class="form-group">
                <label>Tartib raqami</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}">
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost">Bekor qilish</a>
                <button type="submit" class="btn btn-primary">💾 Saqlash</button>
            </div>
        </form>
    </div>
</div>
@endsection
