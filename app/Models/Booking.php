<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 0;
    public const STATUS_CONFIRMED = 1;
    public const STATUS_CANCELLED = 2;
    public const STATUS_COMPLETED = 3;

    protected $fillable = [
        'user_id',
        'resource_id',
        'start_at',
        'end_at',
        'status',
        'cancelled_by',
        'cancel_reason',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at'   => 'datetime',
        'status'   => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }

    public function review()
{
    return $this->hasOne(\App\Models\Review::class);
}
}
