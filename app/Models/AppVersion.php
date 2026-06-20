<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppVersion extends Model
{
    protected $fillable = [
        'app_id', 'version', 'changelog', 'file_path', 'file_name',
        'file_size', 'file_hash', 'min_os_version', 'download_count',
        'is_active', 'released_at',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'released_at' => 'datetime',
        'file_size'   => 'integer',
    ];

    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class);
    }

    public function getFormattedSize(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1073741824) return round($bytes / 1073741824, 1) . ' GB';
        if ($bytes >= 1048576)    return round($bytes / 1048576, 1) . ' MB';
        if ($bytes >= 1024)       return round($bytes / 1024, 1) . ' KB';
        return $bytes . ' B';
    }
}
