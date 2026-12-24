<?php

namespace App\Modules\InternalMessaging\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory;

    protected $table = 'messages';

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'subject',
        'body',
        'read_at',
        'parent_id',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function scopeInbox($query, int $userId)
    {
        return $query->where('receiver_id', $userId)->whereNull('parent_id');
    }

    public function scopeSent($query, int $userId)
    {
        return $query->where('sender_id', $userId)->whereNull('parent_id');
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }
}
