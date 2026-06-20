@extends('admin.layouts.app')
@section('title', "Yangi dastur qo'shish")
@section('page-title', '➕ Yangi dastur')

@push('styles')
<style>
    .section-title { font-size: 13px; font-weight: 600; color: var(--text-2); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid var(--border); }
    .preview-icon { width: 80px; height: 80px; border-radius: 18px; background: var(--bg-hover); border: 2px dashed var(--border); display: flex; align-items: center; justify-content: center; font-size: 36px; cursor: pointer; transition: all 0.2s; overflow:hidden; }
    .preview-icon:hover { border-color: var(--accent); }
</style>
@endpush

@section('content')
<form action="{{ route('admin.apps.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<div style="display:flex; gap:16px; align-items:center; margin-bottom:24px;">
    <a href="{{ route('admin.apps.index') }}" class="btn btn-ghost btn-sm">← Orqaga</a>
    <div style="flex:1;"></div>
    <button type="submit" class="btn btn-primary">💾 Saqlash</button>
</div>

@if($errors->any())
<div class="alert alert-error">
    ⚠️ <div>
        @foreach($errors->all() as $err)
            <div>{{ $err }}</div>
        @endforeach
    </div>
</div>
@endif

<div style="display:grid; grid-template-columns: 1fr 300px; gap:20px; max-width:1200px;">

    <div>
        <div class="card" style="padding:24px; margin-bottom:16px;">
            <div class="section-title">Asosiy ma'lumotlar</div>
            <div class="form-group">
                <label>Dastur nomi *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Masalan: VLC Media Player" required>
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label>Ishlab chiqaruvchi</label>
                    <input type="text" name="developer" value="{{ old('developer') }}" placeholder="Kompaniya yoki developer">
                </div>
                <div class="form-group">
                    <label>Veb-sayt</label>
                    <input type="url" name="website_url" value="{{ old('website_url') }}" placeholder="https://...">
                </div>
            </div>
            <div class="form-group">
                <label>Qisqa tavsif * (max 300 belgi)</label>
                <textarea name="short_description" rows="2" placeholder="Dastur haqida qisqacha..." required>{{ old('short_description') }}</textarea>
            </div>
            <div class="form-group">
                <label>To'liq tavsif *</label>
                <textarea name="description" rows="8" placeholder="Dasturning barcha xususiyatlari, imkoniyatlari..." required>{{ old('description') }}</textarea>
            </div>
            <div class="form-group">
                <label>Teglar (vergul bilan ajrating)</label>
                <input type="text" name="tags" value="{{ old('tags') }}" placeholder="video, media, player, codec">
            </div>
        </div>

        <div class="card" style="padding:24px;">
            <div class="section-title">Birinchi versiya fayli *</div>
            <div class="form-grid-2" style="margin-bottom:16px;">
                <div class="form-group">
                    <label>Versiya raqami *</label>
                    <input type="text" name="version" value="{{ old('version') }}" placeholder="1.0.0" required>
                </div>
                <div class="form-group">
                    <label>O'zgarishlar (changelog)</label>
                    <input type="text" name="changelog" value="{{ old('changelog') }}" placeholder="Birinchi versiya">
                </div>
            </div>
            <div class="form-group">
                <label>Dastur fayli (.exe, .apk, .dmg, .zip ...) *</label>
                <div class="upload-zone" onclick="document.getElementById('file').click()">
                    <div class="upload-icon">📁</div>
                    <div class="upload-text">Faylni bu yerga tashlang yoki bosing</div>
                    <div style="font-size:11px; color:var(--text-2); margin-top:4px;">Maksimal hajm: 1 GB</div>
                </div>
                <input type="file" id="file" name="file" required style="display:none"
                       onchange="document.getElementById('filename-show').textContent = this.files[0]?.name || ''">
                <div id="filename-show" style="font-size:12px; color:var(--green); margin-top:6px;"></div>
            </div>
        </div>
    </div>

    <div>
        <div class="card" style="padding:20px; margin-bottom:16px;">
            <div class="section-title">Kategoriya & Platforma</div>
            <div class="form-group">
                <label>Kategoriya *</label>
                <select name="category_id" required>
                    <option value="">— Tanlang —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->icon ?? '' }} {{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Platforma *</label>
                <select name="platform" required>
                    <option value="windows" @selected(old('platform','windows')=='windows')>🪟 Windows</option>
                    <option value="mac"     @selected(old('platform')=='mac')>🍎 macOS</option>
                    <option value="linux"   @selected(old('platform')=='linux')>🐧 Linux</option>
                    <option value="android" @selected(old('platform')=='android')>🤖 Android</option>
                    <option value="ios"     @selected(old('platform')=='ios')>📱 iOS</option>
                    <option value="web"     @selected(old('platform')=='web')>🌐 Web</option>
                </select>
            </div>
            <div class="form-group">
                <label>Litsenziya *</label>
                <select name="license" required>
                    <option value="free"       @selected(old('license','free')=='free')>✅ Bepul</option>
                    <option value="freemium"   @selected(old('license')=='freemium')>🔓 Freemium</option>
                    <option value="paid"       @selected(old('license')=='paid')>💳 Pullik</option>
                    <option value="opensource" @selected(old('license')=='opensource')>🔑 Open Source</option>
                </select>
            </div>
        </div>

        <div class="card" style="padding:20px; margin-bottom:16px;">
            <div class="section-title">Dastur ikonkasi</div>
            <div style="display:flex; flex-direction:column; align-items:center; gap:12px;">
                <div class="preview-icon" id="iconPreview" onclick="document.getElementById('icon').click()">📦</div>
                <div style="font-size:12px; color:var(--text-2); text-align:center;">PNG, JPG, WEBP<br>512×512 tavsiya etiladi</div>
                <input type="file" id="icon" name="icon" accept="image/*" style="display:none" onchange="previewIcon(this)">
            </div>
        </div>

        <div class="card" style="padding:20px;">
            <div class="section-title">Skrinshotlar</div>
            <div class="upload-zone" onclick="document.getElementById('screenshots').click()">
                <div class="upload-icon">🖼️</div>
                <div class="upload-text">Skrinshotlar qo'shing (max 5)</div>
            </div>
            <input type="file" id="screenshots" name="screenshots[]" multiple accept="image/*" style="display:none" onchange="showScreenshotCount(this)">
            <div id="screenshot-count" style="font-size:12px; color:var(--green); margin-top:6px;"></div>
        </div>
    </div>
</div>

<div style="display:flex; justify-content:flex-end; margin-top:20px; gap:10px;">
    <a href="{{ route('admin.apps.index') }}" class="btn btn-ghost">Bekor qilish</a>
    <button type="submit" class="btn btn-primary">💾 Dasturni saqlash</button>
</div>
</form>
@endsection

@push('scripts')
<script>
function previewIcon(input) {
    if (input.files?.[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('iconPreview').innerHTML =
                `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function showScreenshotCount(input) {
    document.getElementById('screenshot-count').textContent = input.files.length + " ta rasm tanlandi";
}
</script>
@endpush
