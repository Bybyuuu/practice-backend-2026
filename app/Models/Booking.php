<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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
        'end_at' => 'datetime',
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
        return $this->hasOne(Review::class);
    }
}