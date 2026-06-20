<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\App;
use App\Models\Category;
use App\Models\DownloadLog;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_apps'       => App::count(),
            'active_apps'      => App::where('is_active', true)->count(),
            'total_categories' => Category::count(),
            'total_downloads'  => DownloadLog::count(),
            'downloads_today'  => DownloadLog::whereDate('created_at', today())->count(),
            'downloads_week'   => DownloadLog::where('created_at', '>=', now()->subWeek())->count(),
            'top_apps'         => App::orderByDesc('download_count')->limit(5)->get(),
            'recent_apps'      => App::with('category')->latest()->limit(8)->get(),
        ];

        $downloadsChart = DownloadLog::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(fn($row) => ['date' => $row->date, 'count' => $row->count]);

        $categoryStats = Category::withCount(['apps as total_apps', 'activeApps as active_apps'])
            ->withSum('apps', 'download_count')
            ->orderByDesc('apps_sum_download_count')
            ->get();

        return view('admin.dashboard', compact('stats', 'downloadsChart', 'categoryStats'));
    }

    public function stats()
    {
        $platforms = App::selectRaw('platform, COUNT(*) as count, SUM(download_count) as downloads')
            ->groupBy('platform')->get();

        $licenses = App::selectRaw('license, COUNT(*) as count')
            ->groupBy('license')->get();

        $topDownloaded = App::with('category')
            ->orderByDesc('download_count')
            ->limit(20)->get();

        return view('admin.stats', compact('platforms', 'licenses', 'topDownloaded'));
    }
}
