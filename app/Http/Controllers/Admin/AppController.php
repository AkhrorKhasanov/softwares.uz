<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\AppVersion;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AppController extends Controller
{
    // ─── List ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $apps = App::with(['category', 'versions'])
            ->when($request->search,  fn($q) => $q->search($request->search))
            ->when($request->category, fn($q) => $q->where('category_id', $request->category))
            ->when($request->platform, fn($q) => $q->where('platform', $request->platform))
            ->when($request->status === 'active',   fn($q) => $q->where('is_active', true))
            ->when($request->status === 'inactive', fn($q) => $q->where('is_active', false))
            ->when($request->status === 'featured', fn($q) => $q->where('is_featured', true))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.apps.index', compact('apps', 'categories'));
    }

    // ─── Create Form ──────────────────────────────────────────────────────────
    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.apps.create', compact('categories'));
    }

    // ─── Store ────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:200',
            'category_id'       => 'required|exists:categories,id',
            'developer'         => 'nullable|string|max:150',
            'short_description' => 'required|string|max:300',
            'description'       => 'required|string',
            'platform'          => 'required|in:windows,mac,linux,android,ios,web',
            'license'           => 'required|in:free,freemium,paid,opensource',
            'website_url'       => 'nullable|url|max:255',
            'icon'              => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'screenshots.*'     => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'tags'              => 'nullable|string',
            'requirements'      => 'nullable|string',
            'version'           => 'required|string|max:30',
            'file'              => 'required|file|max:1048576', // 1GB
            'changelog'         => 'nullable|string',
        ]);

        $iconPath = null;
        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('apps/icons', 'public');
        }

        $screenshotPaths = [];
        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $screenshot) {
                $screenshotPaths[] = $screenshot->store('apps/screenshots', 'public');
            }
        }

        $app = App::create([
            'category_id'       => $data['category_id'],
            'name'              => $data['name'],
            'slug'              => Str::slug($data['name']),
            'developer'         => $data['developer'] ?? null,
            'short_description' => $data['short_description'],
            'description'       => $data['description'],
            'platform'          => $data['platform'],
            'license'           => $data['license'],
            'website_url'       => $data['website_url'] ?? null,
            'icon'              => $iconPath,
            'screenshots'       => $screenshotPaths ?: null,
            'tags'              => !empty($data['tags']) ? array_map('trim', explode(',', $data['tags'])) : null,
            'requirements'      => !empty($data['requirements']) ? json_decode($data['requirements'], true) : null,
            'version'           => $data['version'],
            'is_active'         => true,
        ]);

        $file = $request->file('file');
        $filePath = $file->store('apps/files/' . $app->id, 'private');

        AppVersion::create([
            'app_id'      => $app->id,
            'version'     => $data['version'],
            'changelog'   => $data['changelog'] ?? null,
            'file_path'   => $filePath,
            'file_name'   => $file->getClientOriginalName(),
            'file_size'   => $file->getSize(),
            'file_hash'   => hash_file('sha256', $file->getRealPath()),
            'is_active'   => true,
            'released_at' => now(),
        ]);

        return redirect()->route('admin.apps.show', $app)
                         ->with('success', "«{$app->name}» muvaffaqiyatli qo'shildi!");
    }

    // ─── Show ─────────────────────────────────────────────────────────────────
    public function show(App $app)
    {
        $app->load(['category', 'versions', 'downloadLogs']);

        return view('admin.apps.show', compact('app'));
    }

    // ─── Edit Form ────────────────────────────────────────────────────────────
    public function edit(App $app)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.apps.edit', compact('app', 'categories'));
    }

    // ─── Update ───────────────────────────────────────────────────────────────
    public function update(Request $request, App $app)
    {
        $data = $request->validate([
            'name'              => 'required|string|max:200',
            'category_id'       => 'required|exists:categories,id',
            'developer'         => 'nullable|string|max:150',
            'short_description' => 'required|string|max:300',
            'description'       => 'required|string',
            'platform'          => 'required|in:windows,mac,linux,android,ios,web',
            'license'           => 'required|in:free,freemium,paid,opensource',
            'website_url'       => 'nullable|url|max:255',
            'icon'              => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'tags'              => 'nullable|string',
        ]);

        if ($request->hasFile('icon')) {
            if ($app->icon) {
                Storage::disk('public')->delete($app->icon);
            }
            $data['icon'] = $request->file('icon')->store('apps/icons', 'public');
        }

        $data['tags'] = !empty($data['tags']) ? array_map('trim', explode(',', $data['tags'])) : null;

        $app->update($data);

        return redirect()->route('admin.apps.show', $app)
                         ->with('success', "Dastur ma'lumotlari yangilandi.");
    }

    // ─── Delete ───────────────────────────────────────────────────────────────
    public function destroy(App $app)
    {
        foreach ($app->versions as $version) {
            Storage::disk('private')->delete($version->file_path);
        }
        if ($app->icon) {
            Storage::disk('public')->delete($app->icon);
        }

        $app->delete();

        return redirect()->route('admin.apps.index')->with('success', "Dastur o'chirildi.");
    }

    // ─── Add New Version ──────────────────────────────────────────────────────
    public function addVersion(Request $request, App $app)
    {
        $data = $request->validate([
            'version'   => 'required|string|max:30',
            'file'      => 'required|file|max:1048576',
            'changelog' => 'nullable|string',
        ]);

        $file = $request->file('file');
        $filePath = $file->store('apps/files/' . $app->id, 'private');

        AppVersion::create([
            'app_id'      => $app->id,
            'version'     => $data['version'],
            'changelog'   => $data['changelog'] ?? null,
            'file_path'   => $filePath,
            'file_name'   => $file->getClientOriginalName(),
            'file_size'   => $file->getSize(),
            'file_hash'   => hash_file('sha256', $file->getRealPath()),
            'is_active'   => true,
            'released_at' => now(),
        ]);

        $app->update(['version' => $data['version']]);

        return back()->with('success', "Yangi versiya {$data['version']} qo'shildi.");
    }

    // ─── Delete Version ───────────────────────────────────────────────────────
    public function deleteVersion(App $app, AppVersion $version)
    {
        abort_unless($version->app_id === $app->id, 404);

        Storage::disk('private')->delete($version->file_path);
        $version->delete();

        return back()->with('success', "Versiya o'chirildi.");
    }

    // ─── Toggle Active ────────────────────────────────────────────────────────
    public function toggle(App $app)
    {
        $app->update(['is_active' => !$app->is_active]);
        $status = $app->is_active ? 'faollashtirildi' : "yashirildi";

        return back()->with('success', "Dastur {$status}.");
    }

    // ─── Toggle Featured ──────────────────────────────────────────────────────
    public function toggleFeatured(App $app)
    {
        $app->update(['is_featured' => !$app->is_featured]);
        $status = $app->is_featured ? "tavsiyaga qo'shildi" : "tavsiyadan olib tashlandi";

        return back()->with('success', "Dastur {$status}.");
    }
}
