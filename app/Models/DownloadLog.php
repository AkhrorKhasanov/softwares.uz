<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DownloadLog extends Model
{
    protected $fillable = [
        'app_id', 'app_version_id', 'ip_address', 'user_agent', 'country',
    ];

    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class);
    }

    public function version(): BelongsTo
    {
        return $this->belongsTo(AppVersion::class, 'app_version_id');
    }
}
