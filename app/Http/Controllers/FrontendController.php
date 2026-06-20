<?php

namespace App\Http\Controllers;

use App\Models\App;
use App\Models\AppVersion;
use App\Models\Category;
use App\Models\DownloadLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FrontendController extends Controller
{
    public function index()
    {
        $featured   = App::featured()->with('category')->latest()->limit(6)->get();
        $categories = Category::withCount('activeApps')->where('is_active', true)->orderBy('sort_order')->get();
        $newest     = App::active()->with('category')->latest()->limit(12)->get();
        $popular    = App::active()->with('category')->orderByDesc('download_count')->limit(12)->get();

        return view('frontend.home', compact('featured', 'categories', 'newest', 'popular'));
    }

    public function browse(Request $request)
    {
        $apps = App::active()->with('category')
            ->when($request->q,        fn($q) => $q->search($request->q))
            ->when($request->category, fn($q) => $q->where('category_id', $request->category))
            ->when($request->platform, fn($q) => $q->byPlatform($request->platform))
            ->when($request->license,  fn($q) => $q->where('license', $request->license))
            ->when($request->sort === 'popular', fn($q) => $q->orderByDesc('download_count'))
            ->when($request->sort === 'rating',  fn($q) => $q->orderByDesc('rating'))
            ->when(!$request->sort,              fn($q) => $q->latest())
            ->paginate(24)
            ->withQueryString();

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('frontend.browse', compact('apps', 'categories'));
    }

    public function show(App $app)
    {
        abort_unless($app->is_active, 404);
        $app->load(['category', 'versions' => fn($q) => $q->where('is_active', true)->orderByDesc('released_at')]);
        $app->incrementViews();

        $related = App::active()
            ->where('category_id', $app->category_id)
            ->where('id', '!=', $app->id)
            ->limit(6)->get();

        return view('frontend.show', compact('app', 'related'));
    }

    public function category(Category $category)
    {
        abort_unless($category->is_active, 404);
        $apps = App::active()
            ->where('category_id', $category->id)
            ->with('category')
            ->paginate(24);

        return view('frontend.category', compact('category', 'apps'));
    }

    public function search(Request $request)
    {
        $term = (string) $request->q;
        $apps = $term !== ''
            ? App::active()->search($term)->with('category')->paginate(20)->withQueryString()
            : App::active()->with('category')->paginate(20)->withQueryString();

        return view('frontend.search', compact('apps', 'term'));
    }

    public function download(App $app, AppVersion $version)
    {
        abort_unless($app->is_active && $version->is_active, 404);
        abort_unless($version->app_id === $app->id, 404);

        DownloadLog::create([
            'app_id'         => $app->id,
            'app_version_id' => $version->id,
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
        ]);

        $app->increment('download_count');
        $version->increment('download_count');

        $fullPath = Storage::disk('private')->path($version->file_path);

        return response()->download($fullPath, $version->file_name);
    }
}
