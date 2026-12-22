<?php

namespace App\Modules\DashboardManagement\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShareClick extends Model
{
    protected $table = 'share_clicks';

    protected $fillable = [
        'share_history_id',
        'ip_address',
        'device_type',
        'user_agent',
        'referrer',
    ];

    public function shareHistory(): BelongsTo
    {
        return $this->belongsTo(ShareHistory::class);
    }
}
