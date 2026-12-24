<?php

namespace App\Modules\CalendarManagement\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalendarEvent extends Model
{
    use HasFactory;

    protected $table = 'calendar_events';

    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'event_type',
        'color',
        'is_all_day',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_all_day' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeType($query, string $type)
    {
        return $query->where('event_type', $type);
    }

    public function scopeBetweenDates($query, string $start, string $end)
    {
        return $query->whereBetween('start_date', [$start, $end]);
    }

    public function getEventColorAttribute(): string
    {
        return match ($this->event_type) {
            'meeting' => '#0d6efd',
            'holiday' => '#198754',
            'notice' => '#ffc107',
            'deadline' => '#dc3545',
            'birthday' => '#6f42c1',
            default => '#6c757d',
        };
    }

    public function getEventTypeColorAttribute(): string
    {
        return match ($this->event_type) {
            'meeting' => 'primary',
            'holiday' => 'success',
            'notice' => 'warning',
            'deadline' => 'danger',
            'birthday' => 'secondary',
            default => 'secondary',
        };
    }

    public function getEventTypeLabelAttribute(): string
    {
        return match ($this->event_type) {
            'meeting' => 'Meeting',
            'holiday' => 'Holiday',
            'notice' => 'Notice',
            'deadline' => 'Deadline',
            'birthday' => 'Birthday',
            default => 'Event',
        };
    }
}
