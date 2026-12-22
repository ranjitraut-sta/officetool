<?php

namespace App\Modules\DashboardManagement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShareHistory extends Model
{
    protected $table = 'share_history';

    protected $fillable = [
        'entity_type',
        'entity_id',
        'platform',
        'share_token',
        'page_url',
        'click_count',
        'ip_address',
        'device_type',
        'user_agent',
    ];

    public function clicks(): HasMany
    {
        return $this->hasMany(ShareClick::class);
    }
}
