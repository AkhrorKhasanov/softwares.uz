<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'name', 'slug', 'icon', 'color', 'description', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($c) {
            if (empty($c->slug)) {
                $c->slug = Str::slug($c->name);
            }
        });
    }

    public function apps(): HasMany
    {
        return $this->hasMany(App::class);
    }

    public function activeApps(): HasMany
    {
        return $this->hasMany(App::class)->where('is_active', true);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
