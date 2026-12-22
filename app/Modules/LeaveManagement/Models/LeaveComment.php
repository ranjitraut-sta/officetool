<?php

namespace App\Modules\LeaveManagement\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveComment extends Model
{
    protected $table = 'leave_comments';

    protected $fillable = [
        'leave_request_id',
        'user_id',
        'comment',
        'type',
    ];

    public function leaveRequest(): BelongsTo
    {
        return $this->belongsTo(LeaveRequest::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}