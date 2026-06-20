<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class App extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'developer', 'short_description',
        'description', 'icon', 'screenshots', 'website_url', 'platform',
        'license', 'version', 'download_count', 'view_count', 'rating',
        'rating_count', 'is_active', 'is_featured', 'is_verified',
        'tags', 'requirements',
    ];

    protected $casts = [
        'screenshots'    => 'array',
        'tags'           => 'array',
        'requirements'   => 'array',
        'is_active'      => 'boolean',
        'is_featured'    => 'boolean',
        'is_verified'    => 'boolean',
        'download_count' => 'integer',
        'view_count'     => 'integer',
        'rating'         => 'float',
    ];

    protected static function booted(): void
    {
        static::creating(function ($app) {
            if (empty($app->slug)) {
                $app->slug = Str::slug($app->name);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(AppVersion::class)->orderByDesc('released_at');
    }

    public function downloadLogs(): HasMany
    {
        return $this->hasMany(DownloadLog::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function scopeByPlatform($query, string $platform)
    {
        return $query->where('platform', $platform);
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'LIKE', "%{$term}%")
              ->orWhere('short_description', 'LIKE', "%{$term}%")
              ->orWhere('developer', 'LIKE', "%{$term}%");
        });
    }

    public function getPlatformBadge(): array
    {
        return match($this->platform) {
            'windows' => ['label' => 'Windows', 'icon' => '🪟', 'color' => '#0078d4'],
            'mac'     => ['label' => 'macOS',   'icon' => '🍎', 'color' => '#555'],
            'linux'   => ['label' => 'Linux',   'icon' => '🐧', 'color' => '#f0781e'],
            'android' => ['label' => 'Android', 'icon' => '🤖', 'color' => '#3ddc84'],
            'ios'     => ['label' => 'iOS',     'icon' => '📱', 'color' => '#007aff'],
            default   => ['label' => 'Web',     'icon' => '🌐', 'color' => '#6366f1'],
        };
    }

    public function getLicenseBadge(): array
    {
        return match($this->license) {
            'free'       => ['label' => 'Bepul',       'color' => '#22c55e'],
            'freemium'   => ['label' => 'Freemium',    'color' => '#f59e0b'],
            'paid'       => ['label' => 'Pullik',      'color' => '#ef4444'],
            'opensource' => ['label' => 'Open Source', 'color' => '#8b5cf6'],
            default      => ['label' => 'Bepul',       'color' => '#22c55e'],
        };
    }

    public function getFormattedSize(): string
    {
        $latest = $this->versions()->where('is_active', true)->first();
        if (!$latest) return '—';
        $bytes = $latest->file_size;
        if ($bytes >= 1073741824) return round($bytes / 1073741824, 1) . ' GB';
        if ($bytes >= 1048576)    return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024)       return round($bytes / 1024, 1) . ' KB';
        return $bytes . ' B';
    }

    public function incrementViews(): void
    {
        $this->increment('view_count');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
