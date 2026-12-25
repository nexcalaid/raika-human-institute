<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'course_id',
        'voucher_code',
        'gross_amount',
        'discount_amount',
        'net_amount',
        'payment_type',
        'snap_token',
        'status',
        'paid_at',
        'raw_notification',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount' => 'integer',
            'discount_amount' => 'integer',
            'net_amount' => 'integer',
            'paid_at' => 'datetime',
            'raw_notification' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function enrollment(): HasOne
    {
        return $this->hasOne(Enrollment::class);
    }
}
