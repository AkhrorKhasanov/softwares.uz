@extends('admin.layouts.app')
@section('title', 'Tahrirlash — ' . $app->name)
@section('page-title', '✏️ ' . $app->name)

@section('content')
<form action="{{ route('admin.apps.update', $app) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')

<div style="display:flex; gap:16px; align-items:center; margin-bottom:24px;">
    <a href="{{ route('admin.apps.show', $app) }}" class="btn btn-ghost btn-sm">← Orqaga</a>
    <div style="flex:1;"></div>
    <button type="submit" class="btn btn-primary">💾 Saqlash</button>
</div>

<div style="display:grid; grid-template-columns: 1fr 300px; gap:20px; max-width:1200px;">
    <div>
        <div class="card" style="padding:24px;">
            <div class="form-group">
                <label>Dastur nomi *</label>
                <input type="text" name="name" value="{{ old('name', $app->name) }}" required>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>Ishlab chiqaruvchi</label>
                    <input type="text" name="developer" value="{{ old('developer', $app->developer) }}">
                </div>
                <div class="form-group">
                    <label>Veb-sayt</label>
                    <input type="url" name="website_url" value="{{ old('website_url', $app->website_url) }}">
                </div>
            </div>
            <div class="form-group">
                <label>Qisqa tavsif *</label>
                <textarea name="short_description" rows="2" required>{{ old('short_description', $app->short_description) }}</textarea>
            </div>
            <div class="form-group">
                <label>To'liq tavsif *</label>
                <textarea name="description" rows="8" required>{{ old('description', $app->description) }}</textarea>
            </div>
            <div class="form-group">
                <label>Teglar</label>
                <input type="text" name="tags" value="{{ old('tags', is_array($app->tags) ? implode(', ', $app->tags) : '') }}">
            </div>
        </div>
    </div>

    <div>
        <div class="card" style="padding:20px; margin-bottom:16px;">
            <div class="form-group">
                <label>Kategoriya *</label>
                <select name="category_id" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($app->category_id == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Platforma *</label>
                <select name="platform" required>
                    @foreach(['windows'=>'🪟 Windows','mac'=>'🍎 macOS','linux'=>'🐧 Linux','android'=>'🤖 Android','ios'=>'📱 iOS','web'=>'🌐 Web'] as $val=>$label)
                        <option value="{{ $val }}" @selected($app->platform == $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Litsenziya *</label>
                <select name="license" required>
                    @foreach(['free'=>'✅ Bepul','freemium'=>'🔓 Freemium','paid'=>'💳 Pullik','opensource'=>'🔑 Open Source'] as $val=>$label)
                        <option value="{{ $val }}" @selected($app->license == $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="card" style="padding:20px;">
            <div class="form-group">
                <label>Ikonka</label>
                <div style="width:80px;height:80px;border-radius:16px;background:var(--bg-hover);
                            display:flex;align-items:center;justify-content:center;font-size:32px;
                            margin-bottom:10px;overflow:hidden;">
                    @if($app->icon)
                        <img src="{{ asset('storage/'.$app->icon) }}" style="width:100%;height:100%;object-fit:cover;">
                    @else 📦 @endif
                </div>
                <input type="file" name="icon" accept="image/*">
            </div>
        </div>
    </div>
</div>
</form>
@endsection
