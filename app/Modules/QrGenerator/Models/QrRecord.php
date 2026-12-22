<?php

namespace App\Modules\QrGenerator\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class QrRecord extends Model
{
    public const LOCAL_TIMEZONE = 'Asia/Kathmandu';

    use HasFactory;

    protected $fillable = [
        'name',
        'qr_code',
        'target_url',
        'expires_at',
        'scan_count',
        'max_scans',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'scan_count' => 'integer',
        'max_scans' => 'integer',
        'expires_at' => 'datetime',
    ];

    public function localExpiresAt(): ?Carbon
    {
        return $this->expires_at?->copy()->setTimezone(self::LOCAL_TIMEZONE);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function hasReachedScanLimit(): bool
    {
        return $this->max_scans !== null && $this->scan_count >= $this->max_scans;
    }

    public function isAvailableForScan(): bool
    {
        return $this->is_active && ! $this->isExpired() && ! $this->hasReachedScanLimit();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(QrScanLog::class);
    }
}
