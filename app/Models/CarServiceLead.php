<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarServiceLead extends Model
{
    protected $fillable = [
        'user_id',
        'service_type',
        'name',
        'mobile',
        'email',
        'status',
        'source',
        'session_key',
        'last_opened_at',
    ];

    protected $casts = [
        'last_opened_at' => 'datetime',
    ];
}
