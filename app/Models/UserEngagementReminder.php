<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserEngagementReminder extends Model
{
    protected $fillable = [
        'user_id',
        'interest_key',
        'title',
        'message',
        'data',
        'due_at',
        'sent_at',
        'last_opened_at',
    ];

    protected $casts = [
        'data' => 'array',
        'due_at' => 'datetime',
        'sent_at' => 'datetime',
        'last_opened_at' => 'datetime',
    ];
}
