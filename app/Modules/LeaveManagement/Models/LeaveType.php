<?php

namespace App\Modules\LeaveManagement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveType extends Model
{
    protected $table = 'leave_types';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'max_days_per_year',
        'allowed_half_day',
        'requires_reason',
        'status',
    ];

    protected $casts = [
        'max_days_per_year' => 'decimal:2',
        'allowed_half_day' => 'boolean',
        'requires_reason' => 'boolean',
    ];

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function balances(): HasMany
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}