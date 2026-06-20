<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AppController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AuthController;

// ─── Frontend Routes ──────────────────────────────────────────────────────────
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/apps', [FrontendController::class, 'browse'])->name('apps.browse');
Route::get('/search', [FrontendController::class, 'search'])->name('apps.search');
Route::get('/category/{category:slug}', [FrontendController::class, 'category'])->name('apps.category');
Route::get('/download/{app:slug}/{version}', [FrontendController::class, 'download'])->name('apps.download');
Route::get('/apps/{app:slug}', [FrontendController::class, 'show'])->name('apps.show');

// ─── Admin Auth ───────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ─── Protected Admin Routes ───────────────────────────────────────────────
    Route::middleware('admin.auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::get('/stats', [DashboardController::class, 'stats'])->name('stats');

        // Apps CRUD
        Route::resource('apps', AppController::class);
        Route::post('/apps/{app}/versions', [AppController::class, 'addVersion'])->name('apps.versions.store');
        Route::delete('/apps/{app}/versions/{version}', [AppController::class, 'deleteVersion'])->name('apps.versions.destroy');
        Route::patch('/apps/{app}/toggle', [AppController::class, 'toggle'])->name('apps.toggle');
        Route::patch('/apps/{app}/featured', [AppController::class, 'toggleFeatured'])->name('apps.featured');

        // Categories
        Route::resource('categories', CategoryController::class);
        Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');

        // Users
        Route::resource('users', UserController::class);
    });
});
