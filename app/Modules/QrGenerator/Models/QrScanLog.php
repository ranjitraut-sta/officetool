<?php

namespace App\Modules\QrGenerator\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QrScanLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'qr_record_id',
        'ip_address',
        'user_agent',
        'device_type',
        'referrer',
        'scanned_at',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
    ];

    public function qrRecord(): BelongsTo
    {
        return $this->belongsTo(QrRecord::class);
    }
}
